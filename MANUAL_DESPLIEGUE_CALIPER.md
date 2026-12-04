# Manual de Arquitectura y Despliegue Automático (CI/CD) — Sistema Caliper

## 1. Arquitectura en el Servidor Linux (`srv017027` — `84.16.229.75`)

| Capa | Carpeta local (Git) | Ruta en Servidor Linux | Servicio / Motor |
| :--- | :--- | :--- | :--- |
| **Sistema Web** | `web/` | `/var/www/html/SistemaCaliper/` | Apache2 (`https://ahusa.cl`) + PHP + JS |
| **Bash Lanzador** | `bash/` | `/Openfields/bash/` | Invocado desde `guardar_datos2.php` -> `ejecuta_validador_jaime.sh` |
| **Python Cola (Encolador)** | `colas/enqueue_task_caliper.py` | `/Openfields/colas/enqueue_task_caliper.py` | `/usr/local/bin/python3.9` -> encola en Redis (`localhost:6379/0`) |
| **Python Ejecutor (Worker)** | `colas/Calyper_Valida_v4_cola.py` | `/Openfields/colas/Calyper_Valida_v4_cola.py` | `systemd`: `celery.service` + monitor `flower.service` (`127.0.0.1:5555`) |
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
  - `/var/www/html/SistemaCaliper/var_entorno.env`
  - `/var/www/html/SistemaCaliper/auth/db.php` *(en Git solo existe la plantilla `web/auth/db.example.php`)*
- **Datos pesados y otros proyectos preservados en el servidor:**
  - El deploy de `web/` **NO usa `--delete`**, por lo que **nunca borra** `Capas/` (1.4 GB), `MapaInventarios/`, `Reportes/`, `Resultados/`, `archivos_subida/`, `archivos_bajar/`, `vendor/`, `CapasUploaded/geo_files/` ni los sub-sitios alojados en el mismo DocumentRoot (`cochamo`, `cochamo_pro`, `compendiobn`, `rutaalpredio`, `feriados`, `metabase`, `Coordinacion-Interinstitucional`).
  - El deploy de `bash/` excluye `/Openfields/bash/log/`.

---

## 3. Cómo desplegar cambios de ahora en adelante (3 comandos)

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

## 4. Comandos útiles de revisión en el servidor Linux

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
