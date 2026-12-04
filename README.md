# Sistema Caliper (AHUSA / OpenFields)

Plataforma web de validación, procesamiento forestal y generación de reportes automatizados (**PHP/JS + Bash + Python 3.9 + Redis + Celery + Flower**), desplegada en Linux (`srv017027` — `https://ahusa.cl`) con **CI/CD automático vía GitHub Actions**.

---

## Arquitectura del Sistema

```mermaid
flowchart TD
    User(["Usuario en Navegador"])
    Dev(["Desarrollador (PC Windows)"])

    subgraph CICD ["Despliegue Automático (GitHub Actions)"]
        Repo["GitHub Repo: jajerez/SistemaCaliper"]
        GHA["Workflow: deploy-caliper.yml\n(php -l · bash -n · py_compile · rsync)"]
    end

    subgraph Linux ["Servidor Linux (srv017027 · 84.16.229.75)"]
        Apache["Apache2 HTTPS (:443)\nahusa.cl"]
        Web["1. Sistema Web (PHP/JS)\n/var/www/html/SistemaCaliper/"]
        Bash["2. Bash Lanzador\n/Openfields/bash/ejecuta_validador_jaime.sh"]
        Cola["3. Python Cola (Encolador)\n/Openfields/colas/enqueue_task_caliper.py"]
        Redis[("Redis Broker\nlocalhost:6379/0")]
        Celery["4. Python Ejecutor (celery.service)\n/Openfields/colas/Calyper_Valida_v4_cola.py"]
        Flower["Monitor Flower (flower.service)\n127.0.0.1:5555"]
        Out[("Resultados y Reportes\n/Openfields/CALYPER_Valida/\n/var/www/html/SistemaCaliper/Reportes/")]
    end

    Dev -->|"git push origin main"| Repo
    Repo --> GHA
    GHA -->|"SSH + rsync (web/, bash/, colas/)\n+ reinicio limpio Celery"| Linux

    User -->|"HTTPS 443"| Apache
    Apache --> Web
    Web -->|"guardar_datos2.php (shell_exec)"| Bash
    Bash -->|"python3.9 (nohup)"| Cola
    Cola -->|"write_report.delay(...)"| Redis
    Redis --> Celery
    Celery --> Out
    Out -->|"Descarga de reportes"| Web
    Flower -.->|"Monitorea cola y workers"| Redis
```

---

## Estructura del Repositorio

| Carpeta | Qué contiene | Destino en Linux |
| :--- | :--- | :--- |
| `web/` | Frontend y backend PHP/JS de Sistema Caliper (`index.php`, `guardar_datos2.php`, `auth/`, `dao/`, `calipercaptura/`, `seguimiento-reporte/`, `iconos/`, `imagenes/`). | `/var/www/html/SistemaCaliper/` |
| `bash/` | Scripts lanzadores y mantenimiento (`ejecuta_validador_jaime.sh`, `cleanup.sh`, etc.). | `/Openfields/bash/` |
| `colas/` | **Python Cola** (`enqueue_task_caliper.py`) y **Python Ejecutor** (`Calyper_Valida_v4_cola.py`). | `/Openfields/colas/` |
| `systemd/` | Plantillas de referencia de `celery.service` y `flower.service`. | `/etc/systemd/system/` *(referencia)* |
| `.github/workflows/` | Pipeline automático `deploy-caliper.yml`. | GitHub Actions |

> **Archivos protegidos (NO están en Git ni se borran en el deploy):**  
> Secretos (`var_entorno.env`, `auth/db.php`), dependencias (`vendor/`), logs (`/Openfields/bash/log/`), datos pesados (`Capas/` 1.4 GB, `MapaInventarios/`, `Reportes/`, `Resultados/`, `archivos_subida/`, `archivos_bajar/`) y otros sub-sitios alojados en el mismo DocumentRoot.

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

# Crear archivos de credenciales locales (copiar desde plantilla)
cp auth/db.example.php auth/db.php   # Editar con usuario/clave real de BD
nano var_entorno.env                 # Definir variables SMTP y entorno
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

Para detalles extendidos, consulta [MANUAL_DESPLIEGUE_CALIPER.md](./MANUAL_DESPLIEGUE_CALIPER.md).
