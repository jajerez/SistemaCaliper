# Arquitectura Actualizada — Servidor `srv017027` (`ahusa.cl`)

> **Última actualización:** 2026-12-13 (Post-ordenamiento profesional en `/srv/openfields/`)  
> **Servidor:** `srv017027` (`84.16.229.75` · Tailscale `100.126.77.123`)  
> **SO / Kernel:** Ubuntu 24.04.5 LTS · Kernel `6.8.0-155-generic` · 1 vCPU · 5.8 GiB RAM (`~3.4 GiB` disponibles) · 143 GB disco (`120 GB` libres)

---

## 1. Arquitectura General de Servicios y Contenedores

```mermaid
flowchart TB
    subgraph EXT["Usuarios, Administradores y Servicios Externos"]
        WEB["Usuarios Web / Clientes\nHTTPS 443"]
        ADMIN["Admin (Windows / S24 Ultra)\nTailscale VPN + SSH ED25519"]
        GHA["GitHub Actions CI/CD\n(CIDRs oficiales api.github.com/meta)"]
        MAIL_GW["Puente Correo HTTPS 443\nGoogle Apps Script\n(evita bloqueo SMTP VPS)"]
    end

    subgraph VPS["srv017027 (84.16.229.75 — Ubuntu 24.04 / Kernel 6.8.0-155)"]
        subgraph SEC["Perímetro y Seguridad"]
            UFW["Firewall UFW\nPermite: 80, 443, 22, tailscale0\n5432 solo Docker 172.16.0.0/12"]
            TS["Tailscale VPN\ntailscale0: 100.126.77.123"]
            F2B["Fail2ban (sshd)\nmaxretry=3, bantime=24h -> 1w"]
            CERT["Certbot Timer (2x/día)\n9 certificados TLS vigentes"]
        end

        APACHE["Apache2 Reverse Proxy + SSL Let's Encrypt\nPuertos 80 / 443 + openfields-apps-web.conf"]

        subgraph WEB_APPS["Aplicaciones Web Nativas"]
            CAL["SistemaCaliper (PHP/JS + Vista Moderna)\n/var/www/html/SistemaCaliper\nahusa.cl"]
            APPS["7 Apps Web Independientes\n/srv/openfields/apps-web/\n(Alias Apache: MapaInventarios, cochamo_pro,\nrutaalpredio, compendiobn, feriados, etc.)"]
            MOODLE["Moodle\n/var/www/html/sites/moodle\nmoodle.ahusa.cl"]
            VET_FE["VetPulse Frontend\n/var/www/veterinaria\nveterinaria.ahusa.cl"]
        end

        subgraph NATIVO["Servicios Nativos (systemd)"]
            CEL["Celery + Redis + Bash\n/Openfields/{bash,colas}\n(permisos 775/664)"]
            GS["GeoServer 2.25.2 (:8080)\n/opt/geoserver\ngeoserver.ahusa.cl"]
            PROD["app-productos (Node.js :3002)\n/srv/openfields/services/app-productos"]
            PG_HOST[("PostgreSQL 16 + PostGIS 3.4\nHost :5432\nveterinaria_db / keycloak_db")]
            MARIA[("MariaDB\nSistemaCaliper / Moodle")]
        end

        subgraph DOCKER["Contenedores Docker (/srv/openfields/docker/ + /opt/keycloak-docker)"]
            KC["keycloak_vetpulse (:8085)\nwww.keycloak.ahusa.cl\nRealms: vetpulse-realm + pmoc-realm"]
            VP["vetpulse-api (:4000)\nveterinaria.ahusa.cl/api"]
            COCH["cochamo-points (:4001)\ncochamo-alojamientos (:3003)"]
            PORT["portainer (:9443)\nportainer.ahusa.cl"]
            N8N["n8n_openfields (:5678, cap 768M)\n/srv/openfields/docker/n8n\nn8n.ahusa.cl"]

            subgraph PMOC["Stack SGUR-PMOC (/srv/openfields/docker/sgur-pmoc)"]
                PMOC_FE["sgur_pmoc_frontend (:5174)\npmoc.ahusa.cl (Nginx + React + GIS)"]
                PMOC_BE["sgur_pmoc_backend (:4100)\nAPI Node 22 + GIS + Cron 09:00 AM"]
                PMOC_DB[("sgur_pmoc_postgis\nPostGIS 3.4 dedicado\nsgur_pmoc_db")]
            end
        end

        AUD["Sistema de Auditoría HTML\n~/auditoria/ (Cron root 07:30 AM)\n+ Backup Diario 03:30 AM"]
    end

    WEB -->|"HTTPS 443"| UFW --> APACHE
    ADMIN -->|"VPN WireGuard"| TS --> UFW
    GHA -->|"SSH :22 + rsync"| UFW --> F2B
    CERT -.->|"Certificados TLS"| APACHE

    APACHE --> CAL
    APACHE -->|"Alias /<app>"| APPS
    APACHE --> MOODLE
    APACHE --> VET_FE
    APACHE --> GS
    APACHE -->|"keycloak.ahusa.cl"| KC
    APACHE -->|"veterinaria.ahusa.cl/api"| VP
    APACHE -->|"portainer.ahusa.cl"| PORT
    APACHE -->|"n8n.ahusa.cl (HTTP+WS)"| N8N
    APACHE -->|"pmoc.ahusa.cl"| PMOC_FE
    APACHE -->|"pmoc.ahusa.cl/api/"| PMOC_BE

    CAL --> CEL
    CAL --> MARIA
    PMOC_FE --> PMOC_BE
    PMOC_BE --> PMOC_DB
    PMOC_BE -.->|"Valida JWT RS256"| KC
    PMOC_BE -.->|"Alertas prendimiento"| MAIL_GW

    VP --> PG_HOST
    VP -.->|"Valida JWT RS256"| KC
    KC --> PG_HOST

    AUD -->|"Inspecciona SSH, UFW, Docker,\n9 URLs HTTPS, 9 SSL, Backups, Parches"| DOCKER
    AUD -->|"POST JSON HTTPS 443"| MAIL_GW
```

---

## 2. Estructura de Directorios Estandarizada (Post-Ordenamiento)

```text
/srv/openfields/
├── docker/                          # Stacks Docker unificados
│   ├── sgur-pmoc/                   # SGUR-PMOC (frontend, backend, PostGIS 3.4)
│   ├── n8n/                         # n8n (https://n8n.ahusa.cl, límite 768 MiB)
│   ├── vetpulse-api/                # API VetPulseOS (https://veterinaria.ahusa.cl)
│   └── cochamo-apis/                # APIs Cochamó (points :4001, alojamientos :3003)
├── apps-web/                        # 7 apps independientes servidas vía Apache Alias
│   ├── MapaInventarios/             # https://ahusa.cl/MapaInventarios
│   ├── cochamo_pro/                 # https://ahusa.cl/cochamo_pro
│   ├── cochamo/                     # https://ahusa.cl/cochamo
│   ├── rutaalpredio/                # https://ahusa.cl/rutaalpredio
│   ├── compendiobn/                 # https://ahusa.cl/compendiobn
│   ├── Coordinacion-Interinstitucional/
│   └── feriados/                    # https://ahusa.cl/feriados
├── services/                        # Servicios nativos (systemd)
│   └── app-productos/               # Node.js :3002 (app-productos.service)
├── scripts/                         # backup-openfields.sh
├── backups/                         # Backups diarios automáticos (03:30 AM)
└── archive/                         # Respaldos retirados (Metabase, configs .bak, legacy)

/var/www/
├── html/
│   ├── SistemaCaliper/              # Núcleo limpio de Calyper + Vista Moderna (web/themes/)
│   └── sites/moodle/                # Moodle (moodle.ahusa.cl)
├── data/moodledata/                 # Datos Moodle
└── veterinaria/                     # Frontend estático VetPulse

/Openfields/                         # Motor Celery/Bash de Calyper (permisos 775/664)
/opt/
├── geoserver/                       # GeoServer 2.25.2 (geoserver.service)
└── keycloak-docker/                 # Keycloak multi-realm (keycloak_vetpulse)
/home/jjerez/                        # auditoria/ + workspace-agy/
```

---

## 3. Pipeline de Auditoría HTML y Alertas (`~/auditoria/`)

```mermaid
flowchart LR
    subgraph TRIG["Ejecución"]
        CRON["Cron root\nDiario 07:30 AM (--alerta)\nSemanal (--siempre)"]
        MAN["Ejecución Manual\nsudo ~/auditoria/auditoria_semanal.sh"]
    end

    subgraph CONFIG["Archivos Editables por jjerez"]
        WL["Whitelist IPs Seguras\n.estado/ips_permitidas.regex\n(Tailscale, ISP Chile, Móvil 186.189.*)"]
        GH["Verificador GitHub Actions\nes_ip_github.py\n(caché 24h de api.github.com/meta)"]
        DEST["Lista de Correos\ndestinatarios_correo.txt\n(1 correo por línea, '#' pausa)"]
        ENV_ROOT["Credenciales Privadas\n/root/.auditoria_mail.env (600)"]
    end

    subgraph CORE["Motor de Auditoría"]
        SH["auditoria_semanal.sh\nSSH, Fail2ban, UFW, Tailscale,\n9 Contenedores, 9 URLs HTTPS,\n9 Certificados TLS, Backups, Parches"]
        TXT["reportes/ULTIMO_REPORTE.txt"]
        PY_HTML["generar_reporte_html.py\nClasifica Crítico/Alto/Medio/Bajo\ny arma gráficos CSS"]
        HTML["reportes/ULTIMO_REPORTE.html"]
        MAILER["enviar_alerta.py\nEnvía 1 correo por destinatario"]
    end

    subgraph OUT["Entrega"]
        GAS["Google Apps Script\nHTTPS 443"]
        INBOX["Bandeja Ejecutiva HTML\n[C:x A:x M:x B:x]"]
    end

    CRON --> SH
    MAN --> SH
    WL --> SH
    GH --> SH
    SH --> TXT --> PY_HTML --> HTML
    TXT --> MAILER
    PY_HTML --> MAILER
    DEST --> MAILER
    ENV_ROOT --> MAILER
    MAILER -->|"POST JSON HTTPS 443"| GAS --> INBOX
```

---

## 4. Rutas Clave de Operación

- **Alias Apache de apps independientes:** `/etc/apache2/conf-available/openfields-apps-web.conf`
- **Correos de auditoría:** `/home/jjerez/auditoria/destinatarios_correo.txt`
- **IPs seguras SSH:** `/home/jjerez/auditoria/.estado/ips_permitidas.regex`
- **Stacks Docker principales:** `/srv/openfields/docker/{sgur-pmoc,n8n,vetpulse-api,cochamo-apis}`
- **Reglas Fail2ban SSH:** `/etc/fail2ban/jail.d/sshd.local`
- **Plan de ordenamiento y rollback:** [PLAN_ORDENAMIENTO_SRV017027.md](./PLAN_ORDENAMIENTO_SRV017027.md)
