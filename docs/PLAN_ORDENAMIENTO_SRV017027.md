# Plan Maestro de Ordenamiento Profesional — Servidor `srv017027` (`ahusa.cl`)

> **Estado de ejecución (2026-12-13):** **Fases 0, 1, 2, 3, 4.1, 4.2 y 6 COMPLETADAS Y VALIDADAS EN VERDE** (`Crit=0`, `Alto=0`, 9/9 contenedores activos, 9/9 servicios `systemd` activos, 9/9 URLs HTTPS OK).  
> **Objetivo:** Dejar `srv017027` con una estructura Linux estándar de nivel producción (`/srv/openfields/` + `/var/www/` limpio + `/opt/` limpio), sacando las aplicaciones independientes de dentro de `SistemaCaliper` **sin romper ninguna URL, base de datos, volumen Docker ni GitHub Actions**.

---

## 1. Diagnóstico Inicial (AS-IS) y Resultado Aplicado

### A. Aplicaciones independientes separadas de `/var/www/html/SistemaCaliper/`
Porque el `DocumentRoot` de `https://ahusa.cl` es `/var/www/html/SistemaCaliper`, vivían mezcladas ahí aplicaciones ajenas al núcleo de Calyper:

| Carpeta original | Tamaño | Destino actual | URL conservada vía Apache `Alias` | Estado |
| :--- | :---: | :--- | :--- | :---: |
| `MapaInventarios/` | 92 MB | `/srv/openfields/apps-web/MapaInventarios` | `https://ahusa.cl/MapaInventarios` | ✅ Migrada |
| `cochamo_pro/` | 9.3 MB | `/srv/openfields/apps-web/cochamo_pro` | `https://ahusa.cl/cochamo_pro` | ✅ Migrada |
| `rutaalpredio/` | 8.7 MB | `/srv/openfields/apps-web/rutaalpredio` | `https://ahusa.cl/rutaalpredio` | ✅ Migrada |
| `compendiobn/` | 136 KB | `/srv/openfields/apps-web/compendiobn` | `https://ahusa.cl/compendiobn/` | ✅ Migrada |
| `Coordinacion-Interinstitucional/` | 60 KB | `/srv/openfields/apps-web/Coordinacion-Interinstitucional` | `https://ahusa.cl/Coordinacion-Interinstitucional` | ✅ Migrada |
| `feriados/` | 12 KB | `/srv/openfields/apps-web/feriados` | `https://ahusa.cl/feriados` | ✅ Migrada |
| `cochamo/` | 12 KB | `/srv/openfields/apps-web/cochamo` | `https://ahusa.cl/cochamo` | ✅ Migrada |
| `metabase/` | 8.8 MB | `/srv/openfields/archive/metabase_*` | Retirado (contenedor eliminado) | ✅ Archivada |
| `seguimiento-reporte/` y `calipercaptura/` | 124 KB | Mantienen ruta en `SistemaCaliper/web/` | `https://ahusa.cl/seguimiento-reporte` y `/calipercaptura` | ℹ️ Trackeadas en Git |

### B. Stacks Docker y Servicios Reubicados
- `~/sgur-pmoc` → **`/srv/openfields/docker/sgur-pmoc`** (`COMPOSE_PROJECT_NAME=sgur-pmoc`, volúmenes PostGIS y uploads conservados). ✅
- `~/n8n` → **`/srv/openfields/docker/n8n`** (`COMPOSE_PROJECT_NAME=n8n`, volumen `n8n_n8n_data` conservado). ✅
- `/var/www/html/app-productos` (`777`) → **`/srv/openfields/services/app-productos`** (`systemd` actualizado y permisos corregidos). ✅
- `/var/www/html/latest.zip` y `Alias /wordpress` muerto → archivado y comentado en `ahusa.cl-le-ssl.conf`. ✅
- `/Openfields` (`777`) → restos legacy archivados y permisos endurecidos a `775`/`664` (`+x` en `bash/*.sh` y `colas/*.py`), `celery` verificado `active`. ✅

---

## 2. Arquitectura Objetivo (TO-BE — Implementada)

```text
/srv/openfields/
├── docker/                          # Stacks Docker unificados
│   ├── sgur-pmoc/                   # SGUR-PMOC (mantiene volúmenes PostGIS/uploads)
│   ├── n8n/                         # n8n (mantiene volumen n8n_n8n_data)
│   ├── vetpulse-api/                # API VetPulseOS
│   └── cochamo-apis/                # APIs Cochamó
├── apps-web/                        # 7 apps web independientes (Apache Alias)
│   ├── MapaInventarios/
│   ├── cochamo_pro/
│   ├── cochamo/
│   ├── rutaalpredio/
│   ├── compendiobn/
│   ├── Coordinacion-Interinstitucional/
│   └── feriados/
├── services/                        # Servicios nativos (systemd)
│   └── app-productos/
├── scripts/                         # backup-openfields.sh
├── backups/                         # Backups diarios automáticos
└── archive/                         # Respaldos retirados (metabase, zips, .bak)

/var/www/
├── html/
│   ├── SistemaCaliper/              # Núcleo limpio de Calyper + Vista Moderna
│   └── sites/moodle/                # Moodle
├── data/moodledata/                 # Datos Moodle
└── veterinaria/                     # Frontend estático VetPulse

/Openfields/                         # Celery + GitHub Actions (permisos 775/664)
/opt/geoserver/                      # GeoServer 2.25.2
/opt/keycloak-docker/                # Keycloak multi-realm
/home/jjerez/                        # auditoria/ + workspace-agy/
```

---

## 3. Registro de Fases Ejecutadas y Comandos de Referencia

### FASE 0 — Respaldo Preventivo ✅
```bash
sudo /srv/openfields/scripts/backup-openfields.sh
sudo mkdir -p /srv/openfields/{apps-web,services,archive}
sudo chown -R jjerez:jjerez /srv/openfields/apps-web /srv/openfields/services /srv/openfields/archive
sudo cp -a /etc/apache2/sites-available/ahusa.cl-le-ssl.conf /srv/openfields/archive/ahusa.cl-le-ssl.conf.bak.$(date +%F)
```

### FASE 1 — Separar Apps Independientes de `SistemaCaliper/` + Apache Alias ✅
- Configuración habilitada en `/etc/apache2/conf-available/openfields-apps-web.conf` (`sudo a2enconf openfields-apps-web`).
- **Rollback Fase 1:** `sudo a2disconf openfields-apps-web && sudo mv /srv/openfields/apps-web/* /var/www/html/SistemaCaliper/ && sudo systemctl reload apache2`

### FASE 2 — Unificar Stacks Docker en `/srv/openfields/docker/` ✅
- `COMPOSE_PROJECT_NAME=sgur-pmoc` y `COMPOSE_PROJECT_NAME=n8n` fijados en sus `.env` antes de mover.
- Ruta `.env` de PMOC actualizada en `/home/jjerez/auditoria/auditoria_semanal.sh`.
- **Rollback Fase 2:** `docker compose down`, mover carpeta de vuelta a `/home/jjerez/` y `docker compose up -d`.

### FASE 3 — Mover `app-productos` a `/srv/openfields/services/` ✅
- Unidad `/etc/systemd/system/app-productos.service` respaldada en `/srv/openfields/archive/app-productos.service.bak` y actualizada.

### FASE 4 — Limpieza de `/var/www/html`, `/Openfields` y `/opt`
- **4.1 `/var/www/html`:** ✅ `latest.zip` archivado, `Alias /wordpress` comentado.
- **4.2 `/Openfields`:** ✅ Restos legacy archivados, permisos `777` → `775/664`, `celery` activo.
- **4.3 `/opt` (opcional pendiente):** archivar restos de extracción vieja de GeoServer en `/opt/` tras verificar con `sudo lsof /opt/start.jar /opt/geoserver-2.25.2-bin.zip`, manteniendo intactos `/opt/geoserver` y `/opt/keycloak-docker`.

### FASE 5 — Cierre de `.env` de `vetpulse-api` y Limpieza Menor de `/home/jjerez` (Opcional)
El `.env` ya fue copiado a `/srv/openfields/docker/vetpulse-api/.env` (`chmod 600`). Para completar el cambio en el `docker-compose.yml` y la auditoría:
```bash
sudo sed -i 's|/var/www/vetpulse-api/.env:/app/.env|./.env:/app/.env|g' /srv/openfields/docker/vetpulse-api/docker-compose.yml
cd /srv/openfields/docker/vetpulse-api && docker compose up -d
sed -i 's|/var/www/vetpulse-api/.env|/srv/openfields/docker/vetpulse-api/.env|g' /home/jjerez/auditoria/auditoria_semanal.sh
```

Limpieza opcional de `/home/jjerez/`:
- `iniciar_geoserver.sh` (script obsoleto con `pkill -9 java`, GeoServer ya usa `systemd`) → archivar en `/srv/openfields/archive/`.
- `python_exp/` (scripts PoC antiguos de pruebas de seguridad de mayo 2026 sin uso) → eliminar con `sudo rm -rf /home/jjerez/python_exp`.

### FASE 6 — Verificación Total Final ✅
```bash
docker ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}"
systemctl is-active apache2 postgresql mariadb redis-server celery geoserver app-productos fail2ban tailscaled
sudo /home/jjerez/auditoria/auditoria_semanal.sh 1 --siempre
```

---

## 4. Nota sobre `seguimiento-reporte/` y `calipercaptura/`
Ambas carpetas viven dentro de `jajerez/SistemaCaliper` (`web/seguimiento-reporte/` y `web/calipercaptura/`). Si en el futuro se migran al repositorio separado de aplicaciones web independientes:
1. Migrar su código al repositorio de apps web.
2. Quitarlas de `web/` en `SistemaCaliper` para que `deploy-caliper.yml` no las recree.
3. Moverlas en el servidor a `/srv/openfields/apps-web/` y añadir sus `Alias` en `/etc/apache2/conf-available/openfields-apps-web.conf`.
