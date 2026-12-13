# Respaldo Look & Feel Clásico — SistemaCaliper (Rollback Rápido)

Esta carpeta guarda una copia exacta de los archivos originales de `SistemaCaliper/web/` **antes** de agregar el selector de vista moderna OpenFields (`web/themes/openfields-modern.*`).

## Cómo hacer rollback en 5 segundos

### Opción 1 — Desde la propia página (sin tocar archivos)
- Haz clic en el botón **"Vista Clásica"** en la barra superior (o cierra sesión). La vista moderna **solo** se activa manualmente cuando el usuario autenticado presiona el botón.

### Opción 2 — Restaurar archivos desde este respaldo (Windows PowerShell)
```powershell
Copy-Item ".\web\backup_lookfeel_clasico\index.php.bak" ".\web\index.php" -Force
Copy-Item ".\web\backup_lookfeel_clasico\styles_caliper.css.bak" ".\web\styles_caliper.css" -Force
```

### Opción 3 — Restaurar en servidor Linux (`srv017027`)
```bash
cp /var/www/html/SistemaCaliper/backup_lookfeel_clasico/index.php.bak /var/www/html/SistemaCaliper/index.php
cp /var/www/html/SistemaCaliper/backup_lookfeel_clasico/styles_caliper.css.bak /var/www/html/SistemaCaliper/styles_caliper.css
```

### Opción 4 — Rollback por Git
```bash
git revert HEAD
```
