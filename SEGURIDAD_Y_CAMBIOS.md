# Seguridad, CAPTCHA y Registro de Cambios — Sistema Caliper

Documento de referencia con las medidas de seguridad implementadas en `SistemaCaliper` y el historial de parches aplicados el **2026-12-05**.

---

## 1. Protección Anti-Bots: CAPTCHA Propio, Honeypot y Rate Limiting

Para frenar registros falsos, fuerza bruta y abuso de la cuota de correo sin depender de APIs externas de pago ni de la extensión `php-gd`, toda la lógica de defensa se centralizó en `web/auth/security.php` y `web/auth/captcha.php`.

### Cómo funciona
1. **CAPTCHA visual SVG (`web/auth/captcha.php`):**
   - Genera un código aleatorio de 5 caracteres sin letras ambiguas (`ABCDEFGHJKLMNPQRSTUVWXYZ23456789`) con rotación, líneas y puntos de ruido en formato `image/svg+xml`.
   - Se guarda en `$_SESSION['caliper_captcha']` con vigencia de **5 minutos** y **uso único** (se destruye inmediatamente al validarlo para evitar ataques de repetición).
   - Integrado con botón de recarga y recarga automática tras error en `register.php`, `login.php` y `forgot_password.php`.
2. **Campo Honeypot (`website`):**
   - Campo oculto fuera de pantalla que los usuarios reales no ven; si un bot lo rellena, la solicitud se rechaza en servidor.
3. **Rate Limiting por IP (`/tmp/caliper_ratelimit`):**
   - Contador atómico por archivo con `flock` usando `hash('sha256', accion + REMOTE_ADDR)`.

| Endpoint | Protección activa | Límite por IP |
| :--- | :--- | :--- |
| `web/auth/register_api.php` | CAPTCHA + Honeypot + Rate Limit + Transacción BD | 5 intentos / 15 min |
| `web/auth/send_reset_email.php` | CAPTCHA + Honeypot + Rate Limit + Anti-enumeración | 5 intentos / 15 min |
| `web/auth/authenticate.php` | CAPTCHA + Honeypot + Rate Limit + `session_regenerate_id` | 10 intentos / 15 min |
| `web/auth/update_password.php` | Rate Limit + Token válido + Mín. 8 caracteres | 10 intentos / 15 min |
| `web/guardar_datos2.php` | Rate Limit + Validación de extensión/tamaño + `escapeshellarg` | 10 ejecuciones / 15 min |
| `web/CapasUploaded/uploadCapas.php` | Rate Limit + Extensión `.geojson` forzada + `.htaccess` | 15 subidas / 15 min |
| `web/dao/indice_sitio_dao.php` | Rate Limit + Validación numérica | 20 envíos / 15 min |

---

## 2. Hardening de Sesiones y Autenticación

- **Cookies seguras (`iniciarSesionSegura()`):** aplicadas en `web/index.php` y en todos los scripts de `web/auth/` con `HttpOnly = true`, `SameSite = Lax` y `Secure = true` bajo HTTPS.
- **Prevención de fijación de sesión:** `session_regenerate_id(true)` al iniciar sesión (`authenticate.php`), confirmar correo (`confirm.php`) y restablecer clave (`update_password.php`).
- **Cierre de sesión limpio (`logout.php`):** limpia `$_SESSION`, expira la cookie de sesión y ejecuta `session_destroy()`.
- **Confirmación obligatoria de cuenta:** `register_api.php` registra con `is_active = 0` dentro de una transacción MySQL; si el correo falla, hace `rollback()` para no dejar usuarios huérfanos. El enlace usa HTTPS (`https://ahusa.cl/auth/confirm.php`).
- **Anti-enumeración en recuperación de clave:** `send_reset_email.php` devuelve el mismo mensaje genérico exista o no el correo registrado, e invalida tokens previos del usuario.
- **Validaciones de entrada:** contraseñas de mínimo 8 caracteres, validación de email con `filter_var(..., FILTER_VALIDATE_EMAIL)` y formato estricto de usuario (`^[a-zA-Z0-9._-]{3,50}$`).

---

## 3. Registro de Vulnerabilidades Corregidas (2026-12-05)

| Severidad | Hallazgo | Archivos modificados | Remediación aplicada |
| :--- | :--- | :--- | :--- |
| **CRÍTICA** | **RCE por subida de archivos arbitrarios:** el nombre original (`$file['name']`) se concatenaba sin validar extensión ni usar `basename()`, permitiendo subir archivos `.php` con contenido JSON válido. | `web/CapasUploaded/uploadCapas.php` | Se fuerza extensión `.geojson`, se sanitiza el nombre con `basename()` + regex, se valida `POST`/`UPLOAD_ERR_OK` y se genera automáticamente `geo_files/.htaccess` denegando ejecución de `.php/.phtml/.phar/.cgi/.pl/.sh`. |
| **CRÍTICA** | **Inyección de comandos y subida sin validar:** `escapeshellcmd()` usado sobre argumentos entre comillas con entrada sin sanitizar; carga doble de `archivoparcelas`; `archivovolumen` sin validar extensión ni tamaño. | `web/guardar_datos2.php`, `bash/ejecuta_validador_jaime.sh` | Reemplazo por `escapeshellarg()` individual por argumento, sanitización estricta (`[a-zA-Z0-9._-]`) de `numero_proceso` y nombres de archivo en PHP y Bash, validación de `.xlsx/.xls/.csv` y tope de 2 MB en ambos archivos, y eliminación del `source /path/to/virtualenv/bin/activate` roto. |
| **ALTA** | **Path Traversal y XSS reflejado:** `scandir($_POST['directoryPath'])` permitía listar carpetas fuera de `Reportes/` e imprimía nombres/rutas sin escapar en HTML. | `web/scripts_pestana.php` | Restricción estricta a `Reportes/<carpeta_valida>` mediante regex + verificación `realpath()` dentro de `web/Reportes/`, y escape completo con `htmlspecialchars()` y `rawurlencode()`. |
| **ALTA** | **Abuso de formularios `auth/`, fuerza bruta y enumeración:** ausencia de CAPTCHA/rate-limit, `update_password.php` no asignaba `$_SESSION['username']`, `login.php` redirigía a `welcome.php` inexistente en `auth/`. | `web/auth/{security,captcha,register,register_api,login,authenticate,forgot_password,send_reset_email,reset_password,update_password,confirm,logout}.php` | Implementación de CAPTCHA SVG + honeypot + rate limit, `session_regenerate_id(true)`, respuesta genérica en reset, redirección corregida a `../index.php` y carga completa de sesión en `update_password.php`. |
| **MEDIA** | **Errores internos expuestos, spoofing de IP y bug en `bind_param`:** `ahusa_dao.php` pasaba 5 variables para 4 `?` y confiaba en `HTTP_X_FORWARDED_FOR`; DAOs imprimían `$conn->error`. | `web/dao/{ahusa_dao,indice_sitio_dao,ruta_dao}.php` | Se agregó `AND aplicacion = ?` al `UPDATE` de `ahusa_dao.php`, se utiliza `REMOTE_ADDR`, se validan fechas (`Y-m-d`) y valores numéricos, y se ocultan mensajes internos de MySQL. |
| **BAJA** | **Autoterminación de SSH en CI/CD:** `pkill -TERM -f "celery ..."` coincidía con su propia sesión SSH remota en GitHub Actions (`exit code 255`). | `.github/workflows/deploy-caliper.yml` | Reemplazado por `pkill -TERM -f "[c]elery -A Calyper_Valida_v4_cola worker"`. |

---

## 4. Arquitectura de Correo (Resumen)

- **Driver activo (`MAIL_DRIVER=apps_script`):** `web/auth/mailer.php` envía por **HTTPS (`443`)** contra un Web App propio de Google Apps Script autenticado por token secreto (`APPS_SCRIPT_TOKEN`), sorteando el bloqueo saliente de puertos SMTP (`25/465/587/2525`) de la VPS sin depender de APIs comerciales.
- **Driver de respaldo (`MAIL_DRIVER=smtp`):** `PHPMailer` listo para usar con `465`/`587` cambiando solo `var_entorno.env`.
- **Credenciales fuera de Git:** `/var/www/html/SistemaCaliper/var_entorno.env` vive solo en el servidor con permisos `chmod 640` y grupo `www-data` (plantilla en `web/var_entorno.env.example`).

---

## 5. Registro de Mejoras de Interfaz, Seguridad y Ordenamiento (2026-12-12 / 2026-12-13)

- **Vista Moderna OpenFields en `SistemaCaliper` (`web/themes/`):**
  - Interfaz moderna opcional inspirada en `SGUR-PMOC`, restringida estrictamente a usuarios autenticados (`isset($_SESSION['username'])`) mediante botón de alternancia (Clásica / Moderna).
  - 5 paletas de colores en vivo (`Clásico` con `darkgreen` original, `PMOC`, `OpenFields`, `Grafito` y `Claro`), logotipo OpenFields en badge blanco limpio, tooltips interactivos `ⓘ` y formulario *Procesa Inventario* compactado a 1 pantalla.
  - Respaldo completo para rollback inmediato en `web/backup_lookfeel_clasico/`.
- **Ordenamiento Profesional del Servidor `srv017027` (ver [docs/PLAN_ORDENAMIENTO_SRV017027.md](./docs/PLAN_ORDENAMIENTO_SRV017027.md)):**
  - Separación de 7 aplicaciones web independientes fuera de `/var/www/html/SistemaCaliper/` hacia `/srv/openfields/apps-web/` conservando URLs vía `/etc/apache2/conf-available/openfields-apps-web.conf`.
  - Unificación de stacks Docker (`sgur-pmoc` y `n8n`) en `/srv/openfields/docker/` conservando volúmenes, retiro de `metabase`, y traslado de `app-productos` a `/srv/openfields/services/app-productos` (corrigiendo permisos `777`).
  - Endurecimiento de `/Openfields` de permisos `777` a `775/664` (`+x` en `bash/*.sh` y `colas/*.py`), archivado de `/var/www/html/latest.zip` y retiro de `Alias /wordpress` muerto.
- **Hardening y Auditoría HTML (`~/auditoria/`):**
  - 59 parches de seguridad Ubuntu 24.04 aplicados (kernel `6.8.0-155-generic`, 0 parches pendientes).
  - Fail2ban SSH endurecido (`maxretry=3`, `bantime=24h -> 1w`) y 9 certificados Let's Encrypt vigentes (60–89 días).
  - Reporte HTML ejecutivo con gráficos CSS, clasificación `Crítico / Alto / Medio / Bajo`, lista editable de destinatarios (`destinatarios_correo.txt`) y validación dinámica de IPs oficiales de GitHub Actions (`es_ip_github.py` contra `api.github.com/meta`).
