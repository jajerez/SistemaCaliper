# Manual de Arquitectura y Despliegue Automático (CI/CD) — Sistema Caliper

## 1. Arquitectura en el Servidor Linux (`srv017027` — `84.16.229.75`)

| Capa | Carpeta local (Git) | Ruta en Servidor Linux | Servicio / Motor |
| :--- | :--- | :--- | :--- |
| **Sistema Web** | `web/` | `/var/www/html/SistemaCaliper/` | Apache2 (`https://ahusa.cl`) + PHP + JS |
| **Bash Lanzador** | `bash/` | `/Openfields/bash/` | Invocado desde `guardar_datos2.php` -> `ejecuta_validador_jaime.sh` |
| **Python Cola (Encolador)** | `colas/enqueue_task_caliper.py` | `/Openfields/colas/enqueue_task_caliper.py` | `/usr/local/bin/python3.9` -> encola en Redis (`localhost:6379/0`) |
| **Python Ejecutor (Worker)** | `colas/Calyper_Valida_v4_cola.py` | `/Openfields/colas/Calyper_Valida_v4_cola.py` | `systemd`: `celery.service` + monitor `flower.service` (`127.0.0.1:5555`) |
| **Motor de Correo** | `web/auth/mailer.php` | `/var/www/html/SistemaCaliper/auth/mailer.php` | `MAIL_DRIVER=apps_script` (HTTPS 443 vía Google Apps Script) o `smtp` (`PHPMailer`) |
| **Acceso Remoto VPN** | *(n/a)* | `~/workspace-agy/` + interfaz `tailscale0` | **Tailscale (WireGuard)** + SSH llave `ED25519` + `tmux` + Antigravity CLI (`agy`) |
| **Respaldo systemd** | `systemd/` | `/etc/systemd/system/{celery,flower}.service` | Referencia (no se sobrescribe por CI/CD) |

### Flujo de ejecución completo
1. El usuario sube datos en `https://ahusa.cl` (`index.php` -> `guardar_datos2.php`).
2. `guardar_datos2.php` ejecuta `bash /Openfields/bash/ejecuta_validador_jaime.sh "$numero_proceso" "$horaMinutoSegundo" "$nombreArchivoVolumen"`.
3. El bash ejecuta en segundo plano `/usr/local/bin/python3.9 /Openfields/colas/enqueue_task_caliper.py ...` y deja log en `/Openfields/bash/log/logfile_<proceso>.log`.
4. `enqueue_task_caliper.py` llama `write_report.delay(...)`, enviando la tarea a **Redis (`:6379`)**.
5. El servicio **`celery.service`** (corriendo 24/7 con `/Openfields/colas/Calyper_Valida_v4_cola.py`) toma la tarea y genera los resultados/reportes en `/Openfields/CALYPER_Valida/` y `/var/www/html/SistemaCaliper/Reportes/`.

---

## 2. Qué está protegido y NUNCA se borra ni se sube a GitHub

- **Secretos excluidos de Git y del `rsync`:**
  - `/var/www/html/SistemaCaliper/var_entorno.env` *(en Git solo existe la plantilla `web/var_entorno.env.example`, también excluida del `rsync` público)*
  - `/var/www/html/SistemaCaliper/auth/db.php` *(en Git solo existe la plantilla `web/auth/db.example.php`)*
- **Datos pesados y otros proyectos preservados en el servidor:**
  - El deploy de `web/` **NO usa `--delete`**, por lo que **nunca borra** `Capas/` (1.4 GB), `MapaInventarios/`, `Reportes/`, `Resultados/`, `archivos_subida/`, `archivos_bajar/`, `vendor/`, `CapasUploaded/geo_files/` ni los sub-sitios alojados en el mismo DocumentRoot (`cochamo`, `cochamo_pro`, `compendiobn`, `rutaalpredio`, `feriados`, `metabase`, `Coordinacion-Interinstitucional`).
  - El deploy de `bash/` excluye `/Openfields/bash/log/`.

---

## 3. Arquitectura y Configuración de Correo (HTTPS 443 / SMTP)

### Por qué se usa salida HTTPS (`443`)
El firewall perimetral del proveedor de la VPS (`srv017027`) bloquea todo el tráfico saliente en puertos SMTP (`25`, `465`, `587` y `2525`), mientras que `UFW` en Ubuntu permite tráfico saliente normalmente. Por esa razón, el envío se realiza por **HTTPS (`443`)** contra un puente propio en **Google Apps Script**, evitando tanto el bloqueo del VPS como la dependencia de APIs comerciales de pago (SendGrid/MailerSend).

### Componentes involucrados
1. **`web/auth/mailer.php`** — Helper único con función `enviarCorreoSMTP($toEmail, $toName, $subject, $htmlBody)`:
   - Carga `/var/www/html/SistemaCaliper/var_entorno.env` mediante `vlucas/phpdotenv`.
   - Si `MAIL_DRIVER=apps_script` *(configuración actual)*: realiza `POST` JSON con `cURL` sobre HTTPS (`443`) siguiendo el redirect `302` de Google Apps Script y valida `{ "ok": true }`.
   - Si `MAIL_DRIVER=smtp` *(alternativa lista si el VPS abre `465`/`587`)*: usa `PHPMailer` con `SSL` (`465`), `STARTTLS` (`587`) o sin cifrado (`25`).
2. **`web/auth/register_api.php`** — Registro de usuarios con confirmación obligatoria:
   - Inserta en `usuarios` con `is_active = 0` dentro de una **transacción MySQL**.
   - Envía correo HTML con enlace `https://ahusa.cl/auth/confirm.php?token=...`.
   - Si el correo falla, ejecuta `rollback()` para evitar cuentas huérfanas bloqueadas.
3. **`web/auth/confirm.php` y `web/auth/authenticate.php`**:
   - `confirm.php` activa la cuenta (`is_active = 1`, limpia `token`) al abrir el enlace.
   - `authenticate.php` solo permite iniciar sesión a usuarios con `is_active = 1`.
4. **`web/auth/send_reset_email.php`** — Recuperación de contraseña:
   - Inserta token en `password_resets` (expiración 1 hora) dentro de una transacción y envía el enlace `https://ahusa.cl/auth/reset_password.php?token=...` vía `mailer.php`.

### Variables en `/var/www/html/SistemaCaliper/var_entorno.env` (solo en el servidor)
```env
# Driver activo: apps_script (HTTPS 443) o smtp (PHPMailer)
MAIL_DRIVER=apps_script
APPS_SCRIPT_URL=https://script.google.com/macros/s/<ID_IMPLEMENTACION>/exec
APPS_SCRIPT_TOKEN=<TOKEN_SECRETO_64_HEX>
SMTP_FROM_EMAIL=acount@ahusa.cl
SMTP_FROM_NAME="Acount AHUSA"

# Para cambiar a SMTP directo (si el VPS habilita 465/587), cambiar MAIL_DRIVER=smtp y definir:
# SMTP_HOST=smtp.ahusa.cl
# SMTP_PORT=465
# SMTP_ENCRYPTION=ssl
# SMTP_AUTH=true
# SMTP_USER=acount@ahusa.cl
# SMTP_PASS=<CLAVE_SMTP>
```

Permisos requeridos en el servidor (legible por `jjerez` y Apache `www-data`, bloqueado para otros):
```bash
sudo chmod 640 /var/www/html/SistemaCaliper/var_entorno.env
sudo chgrp www-data /var/www/html/SistemaCaliper/var_entorno.env
```

### Cómo probar o rotar el token de correo
```bash
# Prueba rápida de envío desde el servidor (sin tocar BD)
php -r 'require "/var/www/html/SistemaCaliper/auth/mailer.php"; enviarCorreoSMTP("destino@correo.com", "Prueba", "Test AHUSA", "<h1>OK</h1>"); echo "OK\n";'

# Generar un nuevo token secreto si se desea rotar credenciales
openssl rand -hex 32
# Luego actualizar el mismo valor en Google Apps Script (SECRET_TOKEN) y en var_entorno.env (APPS_SCRIPT_TOKEN)
```

*(El mismo Web App de Google Apps Script también es reutilizado por `/home/jjerez/auditoria/enviar_alerta.py` con credenciales separadas en `/root/.auditoria_mail.env` `chmod 600` para enviar alertas diarias de seguridad del servidor `srv017027`.)*

Para el detalle completo de CAPTCHA, rate limiting y parches de seguridad aplicados al código fuente, consultar [SEGURIDAD_Y_CAMBIOS.md](./SEGURIDAD_Y_CAMBIOS.md).

---

## 4. Cómo desplegar cambios de ahora en adelante (3 comandos)

Cada vez que modifiques cualquier archivo en `web/`, `bash/` o `colas/`:

```bash
cd "/c/Users/juanu/OneDrive/Proyectos/Paginas Web/SistemaCaliper"
git add .
git commit -m "Describe tu cambio"
git push
```

### Qué hace GitHub Actions automáticamente al hacer `git push`:
1. **Valida sintaxis** de todos los `.php` (`php -l`), `.sh` (`bash -n`) y `.py` (`py_compile`). Si hay un error de sintaxis, **detiene el despliegue antes de romper producción**.
2. **Convierte finales de línea Windows (CRLF) a Linux (LF)** en `.sh` y `.py` automáticamente.
3. **Sincroniza por SSH + `rsync`** las 3 capas (`web/`, `bash/`, `colas/`) con permisos correctos.
4. **Reinicia limpiamente el worker Celery** (`pkill -TERM` sobre el proceso de `jjerez`, y `systemd` lo relanza solo en ~2 segundos gracias a `Restart=always` para cargar el nuevo `Calyper_Valida_v4_cola.py`).
5. **Verifica en vivo** que `apache2`, `redis-server`, `celery`, `flower` y `https://ahusa.cl` respondan bien.

---

## 5. Comandos útiles de revisión en el servidor Linux

```bash
# Ver estado de todos los servicios de Sistema Caliper
systemctl status apache2 redis-server celery flower --no-pager

# Ver logs en tiempo real del ejecutor Python (Celery)
journalctl -u celery -f

# Ver últimos logs de ejecución bash
ls -lt /Openfields/bash/log/ | head -n 10
tail -n 30 /Openfields/bash/log/logfile_jjerez.log

# Ver el panel Flower en tu navegador Windows (vía túnel SSH)
# En tu PC: ssh -L 5555:127.0.0.1:5555 servidor-jjerez
# Luego abrir: http://localhost:5555
```
