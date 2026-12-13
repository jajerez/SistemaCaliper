# Tema Modular "OpenFields Moderno" — SistemaCaliper

Este módulo agrega una **vista moderna, minimalista y centrada** para `SistemaCaliper` (`ahusa.cl`) **sin alterar el diseño clásico por defecto**.

## Cómo funciona
- **Visitantes / no autenticados:** no ven el botón y siempre usan el diseño clásico original (`styles_caliper.css`).
- **Usuarios autenticados:** aparece el botón **"Vista Moderna"** en el menú superior (y dentro del dropdown de perfil/Autenticación).
- Al activarlo se aplica `body.of-modern` (persistido en `localStorage` solo en sesiones autenticadas) y los textos explicativos largos pasan a etiquetas **`ⓘ Info`** que se muestran al pasar el mouse o tocar en móvil.
- Al volver a presionar **"Vista Clásica"** regresa al instante al diseño original.

## Cómo personalizar colores o estilos fácilmente
Edita únicamente el bloque `:root` al inicio de `web/themes/openfields-modern.css`:
- `--of-primary`: `#1b5e20` (Verde Bosque OpenFields)
- `--of-primary-dark`: `#0f3d19`
- `--of-accent`: `#e8a838` (Ámbar / Dorado OpenFields)
- `--of-bg`: `#f4f7f4`
- `--of-max-width`: `1120px`

## Rollback rápido
Ver `web/backup_lookfeel_clasico/ROLLBACK.md`.
