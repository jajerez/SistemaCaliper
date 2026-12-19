<?php
/**
 * Control de acceso estricto para el módulo de Analítica de Tráfico de SistemaCaliper.
 * Solo los correos autorizados de OpenFields pueden ver el dashboard y sus APIs.
 */

require_once dirname(__DIR__) . '/auth/security.php';

const CALIPER_ANALYTICS_ADMINS = [
    'jcjerezt@openfields.cl',
    'juanuco.jb@gmail.com',
];

function obtenerEmailSesionActual($conn): string
{
    iniciarSesionSegura();

    if (!empty($_SESSION['email']) && is_string($_SESSION['email'])) {
        return strtolower(trim($_SESSION['email']));
    }

    $userId   = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
    $username = isset($_SESSION['username']) ? trim((string) $_SESSION['username']) : '';

    if ($userId <= 0 && $username === '') {
        return '';
    }

    // Si el username ya es un correo electrónico
    if ($username !== '' && filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['email'] = strtolower($username);
        return $_SESSION['email'];
    }

    if (!$conn || (isset($conn->connect_error) && $conn->connect_error)) {
        return '';
    }

    $email = '';
    if ($userId > 0) {
        $stmt = $conn->prepare('SELECT email FROM usuarios WHERE id = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                $email = strtolower(trim((string) ($row['email'] ?? '')));
            }
            $stmt->close();
        }
    }

    if ($email === '' && $username !== '') {
        $stmt = $conn->prepare('SELECT email FROM usuarios WHERE username = ? OR email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('ss', $username, $username);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                $email = strtolower(trim((string) ($row['email'] ?? '')));
            }
            $stmt->close();
        }
    }

    if ($email !== '') {
        $_SESSION['email'] = $email;
    }

    return $email;
}

function esAdminAnalitica($conn): bool
{
    $email = obtenerEmailSesionActual($conn);
    if ($email === '') {
        return false;
    }
    return in_array($email, CALIPER_ANALYTICS_ADMINS, true);
}

/**
 * Devuelve todos los identificadores de usuario (usernames y correos en minúsculas)
 * pertenecientes a los administradores en la tabla `usuarios`, para filtrar su propio
 * tráfico sin afectar visitas anónimas ni otros usuarios desde la misma IP/computador.
 */
function obtenerIdentificadoresAdmins($conn): array
{
    $ids = CALIPER_ANALYTICS_ADMINS;
    if ($conn && empty($conn->connect_error)) {
        $placeholders = implode(',', array_fill(0, count(CALIPER_ANALYTICS_ADMINS), '?'));
        $types        = str_repeat('s', count(CALIPER_ANALYTICS_ADMINS));
        $sql          = "SELECT username, email FROM usuarios WHERE LOWER(email) IN ({$placeholders}) OR LOWER(username) IN ({$placeholders})";
        $stmt         = $conn->prepare($sql);
        if ($stmt) {
            $params = array_merge(CALIPER_ANALYTICS_ADMINS, CALIPER_ANALYTICS_ADMINS);
            $stmt->bind_param($types . $types, ...$params);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $u = strtolower(trim((string) ($row['username'] ?? '')));
                    $e = strtolower(trim((string) ($row['email'] ?? '')));
                    if ($u !== '') {
                        $ids[] = $u;
                    }
                    if ($e !== '') {
                        $ids[] = $e;
                    }
                }
            }
            $stmt->close();
        }
    }
    return array_values(array_unique($ids));
}

function exigirAdminAnalitica($conn, bool $comoJson = false): string
{
    iniciarSesionSegura();

    $estaLogueado = !empty($_SESSION['username']) || !empty($_SESSION['user_id']);
    if (!$estaLogueado) {
        if ($comoJson) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Debes iniciar sesión para acceder a la analítica.']);
            exit;
        }
        header('Location: /auth/login.php');
        exit;
    }

    $email = obtenerEmailSesionActual($conn);
    if (!in_array($email, CALIPER_ANALYTICS_ADMINS, true)) {
        http_response_code(403);
        if ($comoJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Acceso restringido solo a administradores autorizados.']);
            exit;
        }
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Acceso restringido</title>'
            . '<style>body{font-family:system-ui,sans-serif;background:#f4f7f5;color:#14231b;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px}'
            . '.box{background:#fff;border:1px solid #d7e3dc;border-radius:16px;padding:32px;max-width:460px;text-align:center;box-shadow:0 8px 24px rgba(0,0,0,.06)}'
            . 'h1{font-size:1.3rem;margin:0 0 10px;color:#991b1b}p{color:#4b6155;font-size:.95rem;margin:0 0 20px}'
            . 'a{display:inline-block;background:#0f3d24;color:#fff;text-decoration:none;padding:10px 18px;border-radius:10px;font-weight:600}</style></head>'
            . '<body><div class="box"><h1>Acceso Restringido (403)</h1>'
            . '<p>El módulo de Analítica de Tráfico está habilitado únicamente para los administradores de OpenFields.</p>'
            . '<a href="/index.php">Volver a Sistema Calyper</a></div></body></html>';
        exit;
    }

    return $email;
}
