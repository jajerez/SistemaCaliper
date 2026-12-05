<?php
/**
 * Utilidades de seguridad para SistemaCaliper:
 * - Sesiones seguras (HttpOnly, SameSite, Secure en HTTPS)
 * - Rate limiting por IP en archivo temporal con bloqueo atómico (flock)
 * - Honeypot anti-bots
 * - CAPTCHA SVG propio (100% gratuito, sin dependencias externas ni php-gd)
 */

function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Obtiene la IP real de conexión (evita spoofing vía X-Forwarded-For cuando Apache recibe directo).
 */
function obtenerIpCliente(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * Aplica límite de peticiones por IP y acción dentro de una ventana de tiempo (segundos).
 *
 * @throws Exception Si la IP excedió el límite permitido.
 */
function verificarRateLimit(string $accion, int $maxIntentos = 10, int $ventanaSeg = 900): void
{
    $dir = sys_get_temp_dir() . '/caliper_ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }

    $clave   = hash('sha256', $accion . '|' . obtenerIpCliente());
    $archivo = $dir . '/' . $clave . '.json';
    $ahora   = time();

    $fp = @fopen($archivo, 'c+');
    if (!$fp) {
        // Si /tmp no fuera escribible, no tumbar la app
        return;
    }

    try {
        if (flock($fp, LOCK_EX)) {
            $contenido = stream_get_contents($fp);
            $tiempos   = json_decode($contenido ?: '[]', true);
            if (!is_array($tiempos)) {
                $tiempos = [];
            }

            // Conservar solo intentos dentro de la ventana
            $tiempos = array_values(array_filter(
                $tiempos,
                static fn($t) => is_int($t) && ($ahora - $t) < $ventanaSeg
            ));

            if (count($tiempos) >= $maxIntentos) {
                $esperaMin = max(1, (int) ceil(($ventanaSeg - ($ahora - $tiempos[0])) / 60));
                flock($fp, LOCK_UN);
                throw new Exception(
                    "Demasiados intentos desde tu dirección IP. Por favor espera {$esperaMin} minuto(s) e intenta nuevamente."
                );
            }

            $tiempos[] = $ahora;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($tiempos));
            fflush($fp);
            flock($fp, LOCK_UN);
        }
    } finally {
        fclose($fp);
    }
}

/**
 * Campo trampa invisible para detectar bots automatizados.
 *
 * @throws Exception Si un bot rellenó el campo oculto.
 */
function verificarHoneypot(string $campo = 'website'): void
{
    if (isset($_POST[$campo]) && trim((string) $_POST[$campo]) !== '') {
        throw new Exception('Solicitud rechazada por validación de seguridad.');
    }
}

/**
 * Genera un CAPTCHA visual SVG (5 caracteres sin letras ambiguas) y guarda el código en sesión.
 */
function generarCaptchaSvg(): string
{
    iniciarSesionSegura();

    $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $largo    = 5;
    $codigo   = '';
    $maxIdx   = strlen($alfabeto) - 1;
    for ($i = 0; $i < $largo; $i++) {
        $codigo .= $alfabeto[random_int(0, $maxIdx)];
    }

    $_SESSION['caliper_captcha'] = [
        'code'       => $codigo,
        'expires_at' => time() + 300, // 5 minutos
    ];

    $ancho = 180;
    $alto  = 54;
    $svg   = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $ancho . '" height="' . $alto . '" viewBox="0 0 ' . $ancho . ' ' . $alto . '">';
    $svg  .= '<rect width="100%" height="100%" rx="6" fill="#f1f5f1"/>';

    // Líneas de ruido
    $coloresRuido = ['#b7ccb7', '#9eb89e', '#c5d6c5', '#a3bfa3'];
    for ($i = 0; $i < 7; $i++) {
        $x1 = random_int(0, $ancho);
        $y1 = random_int(0, $alto);
        $x2 = random_int(0, $ancho);
        $y2 = random_int(0, $alto);
        $c  = $coloresRuido[array_rand($coloresRuido)];
        $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="' . $c . '" stroke-width="1.5"/>';
    }

    // Puntos de ruido
    for ($i = 0; $i < 24; $i++) {
        $cx = random_int(4, $ancho - 4);
        $cy = random_int(4, $alto - 4);
        $c  = $coloresRuido[array_rand($coloresRuido)];
        $svg .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="1.4" fill="' . $c . '"/>';
    }

    // Caracteres con rotación y posición ligeramente aleatoria
    $coloresTexto = ['#193815', '#1d4d1d', '#24523a', '#14332a', '#2c4a1b'];
    for ($i = 0; $i < $largo; $i++) {
        $char = $codigo[$i];
        $x    = 20 + ($i * 31) + random_int(-3, 3);
        $y    = 36 + random_int(-4, 4);
        $rot  = random_int(-18, 18);
        $size = random_int(24, 29);
        $col  = $coloresTexto[array_rand($coloresTexto)];
        $svg .= '<text x="' . $x . '" y="' . $y . '" font-family="monospace, sans-serif" font-weight="bold" font-size="' . $size . '" fill="' . $col . '" transform="rotate(' . $rot . ' ' . $x . ' ' . $y . ')">' . $char . '</text>';
    }

    $svg .= '</svg>';
    return $svg;
}

/**
 * Valida la respuesta del CAPTCHA de sesión (uso único, insensible a mayúsculas).
 *
 * @throws Exception Si falta el código, expiró o no coincide.
 */
function validarCaptcha(?string $respuestaUsuario): void
{
    iniciarSesionSegura();

    $datos = $_SESSION['caliper_captcha'] ?? null;
    // Uso único: se consume inmediatamente para impedir ataques de repetición
    unset($_SESSION['caliper_captcha']);

    if (!is_array($datos) || empty($datos['code']) || empty($datos['expires_at'])) {
        throw new Exception('El código de verificación expiró. Recarga el CAPTCHA e intenta nuevamente.');
    }

    if (time() > (int) $datos['expires_at']) {
        throw new Exception('El código de verificación expiró. Recarga el CAPTCHA e intenta nuevamente.');
    }

    $esperado  = strtoupper(trim((string) $datos['code']));
    $ingresado = strtoupper(trim((string) ($respuestaUsuario ?? '')));

    if ($ingresado === '' || !hash_equals($esperado, $ingresado)) {
        throw new Exception('El código de verificación (CAPTCHA) es incorrecto. Intenta nuevamente.');
    }
}
