# Sistema Caliper (AHUSA / OpenFields)

Plataforma web de validación, procesamiento forestal y generación de reportes automatizados (**PHP/JS + Bash + Python 3.9 + Redis + Celery + Flower**), desplegada en Linux (`srv017027` — `https://ahusa.cl`) con **CI/CD automático vía GitHub Actions**.

---

## Arquitectura de Sistema

```mermaid
flowchart TD
    User(["Usuario en Navegador"])
    Dev(["Desarrollador (PC Windows)"])
    Mobile(["Desarrollador en Celular (Termius + Tailscale)"])

    subgraph VPN ["Red Privada VPN (Tailscale · WireGuard)"]
        TS["Túnel Tailscale (tailscale0 · 100.x.y.z)\nSSH llave ED25519 sin puertos extra"]
    end

    subgraph CICD ["Despliegue Automático (GitHub Actions)"]
        Repo["GitHub Repo: jajerez/SistemaCaliper"]
        GHA["Workflow: deploy-caliper.yml\n(php -l · bash -n · py_compile · rsync)"]
    end

    subgraph Linux ["Servidor Linux (srv017027 · 84.16.229.75)"]
        AgyWS["Workspace Aislado (~/workspace-agy)\ntmux + Antigravity CLI (agy)"]
        Apache["Apache2 HTTPS (:443)\nahusa.cl + openfields-apps-web.conf"]
        Web["1. Sistema Web (PHP/JS + Vista Moderna)\n/var/www/html/SistemaCaliper/"]
        AppsWeb["Apps Independientes (Alias Apache)\n/srv/openfields/apps-web/"]
        Bash["2. Bash Lanzador\n/Openfields/bash/ejecuta_validador_jaime.sh"]
        Cola["3. Python Cola (Encolador)\n/Openfields/colas/enqueue_task_caliper.py"]
        Redis[("Redis Broker\nlocalhost:6379/0")]
        Celery["4. Python Ejecutor (celery.service)\n/Openfields/colas/Calyper_Valida_v4_cola.py"]
        Flower["Monitor Flower (flower.service)\n127.0.0.1:5555"]
        Out[("Resultados y Reportes\n/Openfields/CALYPER_Valida/\n/var/www/html/SistemaCaliper/Reportes/")]
        Mailer["5. Motor de Correo\nauth/mailer.php\n(var_entorno.env)"]
        Aud["6. Auditoría HTML Automática\n~/auditoria/ (Cron 07:30 AM)"]
    end

    subgraph MailCloud ["Salida de Correo (HTTPS :443)"]
        GAS["Google Apps Script Web App\n(Token Secreto + GmailApp)"]
        Inbox(["Bandeja del Usuario"])
    end

    Dev -->|"git push origin main"| Repo
    Mobile -->|"VPN WireGuard"| TS
    Dev -.->|"SSH privado opcional"| TS
    TS -->|"SSH :22 (solo interfaz tailscale0)"| AgyWS
    AgyWS -->|"git push aprobado (gh auth)"| Repo

    Repo --> GHA
    GHA -->|"SSH + rsync (web/, bash/, colas/)\n+ reinicio limpio Celery"| Linux

    User -->|"HTTPS 443"| Apache
    Apache --> Web
    Apache -->|"Alias /MapaInventarios, /cochamo_pro, etc."| AppsWeb
    Web -->|"guardar_datos2.php (shell_exec)"| Bash
    Bash -->|"python3.9 (nohup)"| Cola
    Cola -->|"write_report.delay(...)"| Redis
    Redis --> Celery
    Celery --> Out
    Out -->|"Descarga de reportes"| Web
    Flower -.->|"Monitorea cola y workers"| Redis

    Web -->|"register_api.php\nsend_reset_email.php"| Mailer
    Mailer -->|"POST JSON (HTTPS 443)\nMAIL_DRIVER=apps_script"| GAS
    Aud -->|"Reporte HTML Ejecutivo"| GAS
    GAS -->|"Envío HTML"| Inbox
    Inbox -->|"Enlace https://ahusa.cl/auth/confirm.php"| Apache
```

> **Arquitectura completa del servidor `srv017027` y ordenamiento profesional (`/srv/openfields/`):**  
> Consulta [docs/ARQUITECTURA_SRV017027.md](./docs/ARQUITECTURA_SRV017027.md) (incluye SGUR-PMOC, n8n, Keycloak, VetPulse, GeoServer, Moodle, Apps Web y Auditoría HTML) y el registro de migración en [docs/PLAN_ORDENAMIENTO_SRV017027.md](./docs/PLAN_ORDENAMIENTO_SRV017027.md).

---

## Vista Moderna OpenFields (Look & Feel Opcional)

A partir de diciembre 2026, `SistemaCaliper` incorpora una **Vista Moderna opcional** inspirada en la estética de `SGUR-PMOC`, diseñada sin alterar el funcionamiento ni la vista clásica para visitantes no autenticados:

- **Solo para usuarios autenticados (`isset($_SESSION['username'])`):** aparece un botón en el encabezado de sesión para alternar entre **Vista Clásica** y **Vista Moderna** (preferencia guardada en `localStorage`).
- **5 paletas de colores intercambiables en vivo:** `Clásico` (`darkgreen` original), `PMOC`, `OpenFields`, `Grafito` y `Claro`, con logotipo oficial de OpenFields (badge blanco limpio en proporción nativa).
- **Interfaz limpia y compacta:** menú lateral fijo, barra superior moderna, instrucciones extensas encapsuladas en iconos informativos interactivos `ⓘ`, y formulario **Procesa Inventario** alineado para caber en una sola pantalla.
- **Modular y reversible:** todo el tema vive en `web/themes/openfields-modern.css` y `web/themes/openfields-modern.js` (documentación en [web/themes/README_TEMA_OPENFIELDS.md](./web/themes/README_TEMA_OPENFIELDS.md)), con respaldo completo para rollback rápido en `web/backup_lookfeel_clasico/`.

---

## Arquitectura de Correo (Sin API de Pago)

El servidor VPS (`srv017027`) bloquea a nivel de red todos los puertos SMTP salientes (`25`, `465`, `587` y `2525`). Para enviar correos de **confirmación de registro** y **recuperación de contraseña** sin depender de APIs de pago (SendGrid/MailerSend), el sistema centraliza los envíos en `web/auth/mailer.php` con arquitectura de doble driver:

```mermaid
flowchart LR
    Reg["auth/register_api.php\n(is_active = 0 + transacción)"]
    Reset["auth/send_reset_email.php\n(token 1h + transacción)"]
    Mailer["auth/mailer.php\nenviarCorreoSMTP()"]
    Env[("var_entorno.env\n(solo en servidor, chmod 640)")]
    GAS["Google Apps Script\nHTTPS :443 (Activo)"]
    SMTP["PHPMailer SMTP\n:465 / :587 (Alternativo)"]
    User(["Correo del Usuario"])

    Reg --> Mailer
    Reset --> Mailer
    Env -.->|"MAIL_DRIVER + credenciales"| Mailer
    Mailer -->|"MAIL_DRIVER=apps_script"| GAS
    Mailer -.->|"MAIL_DRIVER=smtp"| SMTP
    GAS --> User
    SMTP -.-> User
```

### Cómo está configurado
- **Controlador central:** `web/auth/mailer.php` lee `var_entorno.env` (vía `vlucas/phpdotenv`) y enruta el envío según `MAIL_DRIVER`:
  - **`apps_script` (activo en producción):** hace un `POST` JSON por **HTTPS (`443`)** a un Web App propio de **Google Apps Script** autenticado con un token secreto de 64 caracteres (`APPS_SCRIPT_TOKEN`), que despacha el correo HTML vía `GmailApp.sendEmail(...)` con `replyTo: acount@ahusa.cl`.
  - **`smtp` (respaldo listo para usar):** usa **`PHPMailer`** (`^6.9`) directo por `465` (SSL) o `587` (STARTTLS). Si el proveedor del VPS habilita salida SMTP en el futuro, basta cambiar `MAIL_DRIVER=smtp` en `var_entorno.env` sin tocar código PHP.
- **Confirmación obligatoria de registro:** `web/auth/register_api.php` crea el usuario con `is_active = 0` dentro de una **transacción MySQL**. Si el envío falla, ejecuta `rollback` automático para no dejar cuentas bloqueadas/huérfanas. Al hacer clic en `https://ahusa.cl/auth/confirm.php?token=...`, la cuenta pasa a `is_active = 1`.
- **Seguridad de credenciales:** `var_entorno.env` nunca se sube a Git ni se sobrescribe en `rsync`, y en el servidor se protege con `chmod 640` y grupo `www-data`. En Git solo vive la plantilla [web/var_entorno.env.example](./web/var_entorno.env.example).

---

## Seguridad, CAPTCHA y Hardening

El sistema incorpora protecciones propias sin servicios externos de pago (detalle completo en [SEGURIDAD_Y_CAMBIOS.md](./SEGURIDAD_Y_CAMBIOS.md)):

- **CAPTCHA SVG gratuito + Honeypot + Rate Limiting (`web/auth/security.php` y `web/auth/captcha.php`):** activos en `register.php`, `login.php` y `forgot_password.php`, más límites por IP en `guardar_datos2.php`, `uploadCapas.php` y `indice_sitio_dao.php`.
- **Sesiones endurecidas:** cookies `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS y `session_regenerate_id(true)` al autenticar, confirmar cuenta o cambiar contraseña.
- **Parches críticos aplicados:** bloqueo de RCE en `CapasUploaded/uploadCapas.php` (extensión `.geojson` forzada + `.htaccess` anti-PHP), prevención de inyección de comandos en `guardar_datos2.php` (`escapeshellarg()` + validación de planillas) y mitigación de Path Traversal/XSS en `scripts_pestana.php` (confinado a `Reportes/`).
- **Acceso remoto seguro vía VPN Tailscale:** la administración y desarrollo móvil (`Termius` + `tmux` + `Antigravity CLI agy`) se realiza sobre el túnel cifrado WireGuard **`tailscale0`** (`100.x.y.z`, regla UFW dedicada) trabajando en un workspace aislado (`~/workspace-agy`) que despliega únicamente mediante `git push` → GitHub Actions.

---

## Estructura del Repositorio

| Carpeta | Qué contiene | Destino en Linux |
| :--- | :--- | :--- |
| `web/` | Frontend y backend PHP/JS de Sistema Caliper (`index.php`, `guardar_datos2.php`, `auth/`, `dao/`, `themes/`, `backup_lookfeel_clasico/`, `calipercaptura/`, `seguimiento-reporte/`, `iconos/`, `imagenes/`). | `/var/www/html/SistemaCaliper/` |
| `docs/` | Arquitectura completa de `srv017027` ([ARQUITECTURA_SRV017027.md](./docs/ARQUITECTURA_SRV017027.md)) y plan de ordenamiento ejecutado ([PLAN_ORDENAMIENTO_SRV017027.md](./docs/PLAN_ORDENAMIENTO_SRV017027.md)). | Documentación Git |
| `bash/` | Scripts lanzadores y mantenimiento (`ejecuta_validador_jaime.sh`, `cleanup.sh`, etc.). | `/Openfields/bash/` |
| `colas/` | **Python Cola** (`enqueue_task_caliper.py`) y **Python Ejecutor** (`Calyper_Valida_v4_cola.py`). | `/Openfields/colas/` |
| `systemd/` | Plantillas de referencia de `celery.service` y `flower.service`. | `/etc/systemd/system/` *(referencia)* |
| `.github/workflows/` | Pipeline automático `deploy-caliper.yml`. | GitHub Actions |

> **Archivos protegidos (NO están en Git ni se borran en el deploy):**  
> Secretos (`var_entorno.env`, `auth/db.php`), dependencias (`vendor/`), logs (`/Openfields/bash/log/`), datos pesados (`Capas/` 1.4 GB, `Reportes/`, `Resultados/`, `archivos_subida/`, `archivos_bajar/`). Las 7 aplicaciones web independientes (`MapaInventarios`, `cochamo_pro`, `cochamo`, `rutaalpredio`, `compendiobn`, `Coordinacion-Interinstitucional`, `feriados`) fueron separadas físicamente en `/srv/openfields/apps-web/` y servidas mediante `/etc/apache2/conf-available/openfields-apps-web.conf`.

---

## Cómo Montarlo en un Servidor Linux desde Cero

### 1. Requisitos del servidor
- **Ubuntu 22.04/24.04** con Apache2 + PHP 8.x + Composer.
- **Python 3.9** (`/usr/local/bin/python3.9`) con `celery`, `flower`, `redis`, `pandas`, `numpy`, `openpyxl`, `matplotlib`, `seaborn`, `scikit-learn`, `scipy`, `PyPDF2`.
- **Redis Server** activo en `localhost:6379`.

### 2. Clonar y ubicar archivos
```bash
git clone https://github.com/jajerez/SistemaCaliper.git
sudo mkdir -p /var/www/html/SistemaCaliper /Openfields/bash/log /Openfields/colas /Openfields/CALYPER_Valida/Parcelas_Inventario
cp -r SistemaCaliper/web/* /var/www/html/SistemaCaliper/
cp SistemaCaliper/bash/*.sh /Openfields/bash/ && chmod +x /Openfields/bash/*.sh
cp SistemaCaliper/colas/*.py /Openfields/colas/ && chmod +x /Openfields/colas/*.py
```

### 3. Configurar secretos y dependencias (solo 1 vez en el servidor)
```bash
# Dependencias PHP
cd /var/www/html/SistemaCaliper && composer install --no-dev

# Crear archivos de credenciales locales (copiar desde plantillas)
cp auth/db.example.php auth/db.php              # Editar con usuario/clave real de BD
cp var_entorno.env.example var_entorno.env      # Editar MAIL_DRIVER, APPS_SCRIPT_URL/TOKEN o SMTP_*
chmod 640 var_entorno.env && sudo chgrp www-data var_entorno.env
```

### 4. Habilitar servicios `systemd` (Celery + Flower + Redis)
```bash
sudo cp SistemaCaliper/systemd/celery.service /etc/systemd/system/
sudo cp SistemaCaliper/systemd/flower.service /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable --now redis-server celery flower apache2
```

---

## Flujo Diario de Despliegue Automático (CI/CD)

Para activar el despliegue automático, configura estos **3 secretos** en **Settings -> Secrets and variables -> Actions**:
- `SSH_HOST`: IP del servidor (`84.16.229.75`)
- `SSH_USER`: usuario Linux (`jjerez`)
- `SSH_PRIVATE_KEY`: llave privada SSH autorizada en el servidor

Cada vez que hagas cambios en `web/`, `bash/` o `colas/`:
```bash
git add .
git commit -m "Mejora en validador / interfaz"
git push
```

GitHub Actions ejecutará automáticamente:
1. Validación de sintaxis (**PHP**, **Bash**, **Python**) y conversión de saltos de línea a `LF`.
2. Sincronización segura por SSH + `rsync` hacia `/var/www/html/SistemaCaliper/`, `/Openfields/bash/` y `/Openfields/colas/`.
3. Reinicio limpio de `celery.service` para recargar `Calyper_Valida_v4_cola.py` en memoria.
4. Verificación de salud de `apache2`, `redis-server`, `celery`, `flower` y `https://ahusa.cl`.

---

## Comandos Rápidos de Diagnóstico en Linux

```bash
# Estado de todos los servicios
systemctl status apache2 redis-server celery flower --no-pager

# Logs en vivo del Python ejecutor (Celery)
journalctl -u celery -f

# Últimos logs del Bash lanzador
ls -lt /Openfields/bash/log/ | head -n 10

# Abrir monitor Flower desde Windows vía túnel SSH
# ssh -L 5555:127.0.0.1:5555 servidor-jjerez  ->  http://localhost:5555
```

Para detalles extendidos de despliegue y seguridad, consulta [MANUAL_DESPLIEGUE_CALIPER.md](./MANUAL_DESPLIEGUE_CALIPER.md) y [SEGURIDAD_Y_CAMBIOS.md](./SEGURIDAD_Y_CAMBIOS.md).
