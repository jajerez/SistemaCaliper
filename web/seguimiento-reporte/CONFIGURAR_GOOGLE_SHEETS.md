# 📋 Configuración de Google Sheets para el Dashboard

## 🔧 **Paso 1: Configurar el Google Sheet**

### 1.1 Hacer público el Google Sheet
1. Abre tu Google Sheet
2. Haz clic en **"Compartir"** (esquina superior derecha)
3. Cambia de **"Restringido"** a **"Cualquier persona con el enlace puede ver"**
4. Haz clic en **"Listo"**

### 1.2 Obtener el ID del Google Sheet
1. Copia la URL de tu Google Sheet
2. El ID está entre `/d/` y `/edit` en la URL
3. Ejemplo: `https://docs.google.com/spreadsheets/d/`**`1f2vGEVI0M4Mf2ivsxQ-G85o3Q67cOiCs1hIFP5p5_K0`**`/edit`
4. El ID es: `1f2vGEVI0M4Mf2ivsxQ-G85o3Q67cOiCs1hIFP5p5_K0`

## 📊 **Paso 2: Estructura de las Hojas**

### 2.1 Hoja "Proyectos"
Debe tener estas columnas:
- `ID_Proyecto` (A)
- `Nombre_Proyecto` (B)
- `Estado_Actual` (C)
- `Empresa_Consultora` (D)
- `Fecha_Inicio_Proyecto` (E)
- `Duracion_Total_Semanas` (F)
- `Semana_Actual` (G)
- `Hito_Actual` (H)
- `Proximo_Hito` (I)
- `Fecha_Proximo_Hito` (J)
- `Observaciones` (K)

### 2.2 Hoja "Hitos"
Debe tener estas columnas:
- `ID_Proyecto` (A)
- `ID_Hito` (B)
- `Descripcion_Hito` (C)
- `Semana_Entrega` (D)
- `Fecha_Calculada` (E)
- `Estado` (F)
- `Fecha_Entrega_Real` (G)
- `Observaciones` (H)
- `Numero_Informe` (I)
- `Fecha_Actualizacion` (J)
- `Dias_Retraso` (K)

### 2.3 Hoja "Etapas"
Debe tener estas columnas:
- `ID_Etapa` (A)
- `ID_Proyecto` (B)
- `Nombre_Etapa` (C)
- `Estado` (D)
- `Fecha_Inicio` (E)
- `Fecha_Fin` (F)
- `Responsable` (G)
- `Observaciones` (H)
- `Progreso` (I)

## 🔧 **Paso 3: Actualizar el Dashboard**

### 3.1 Cambiar el ID del Google Sheet
1. Abre el archivo `script.js`
2. Busca la línea: `const sheetId = '1f2vGEVI0M4Mf2ivsxQ-G85o3Q67cOiCs1hIFP5p5_K0';`
3. Reemplaza con tu ID real

### 3.2 Probar la conexión
1. Abre el dashboard en el navegador
2. Haz clic en **"Cargar Datos Reales"**
3. Revisa la consola del navegador (F12) para ver los logs

## 🚨 **Solución de Problemas**

### Error 403 (Forbidden)
- Verifica que el Google Sheet esté configurado como público
- Asegúrate de que el ID sea correcto

### Error 404 (Not Found)
- Verifica que los nombres de las hojas sean exactos: "Proyectos", "Hitos", "Etapas"
- Asegúrate de que las hojas existan en el Google Sheet

### Datos no se cargan
- Revisa la consola del navegador (F12) para ver errores específicos
- Verifica que las columnas tengan los nombres exactos
- Asegúrate de que haya datos en las hojas

## 📝 **Ejemplo de Datos**

### Proyectos
```
ID_Proyecto | Nombre_Proyecto | Estado_Actual | Empresa_Consultora
1           | Sistema CONAF    | En ejecución  | INDATA
2           | Portal Web       | En licitación | TBD
```

### Hitos
```
ID_Proyecto | ID_Hito | Descripcion_Hito | Estado
1           | 1       | Informe 1        | Entregado
1           | 2       | Informe 2        | En proceso
```

### Etapas
```
ID_Etapa | ID_Proyecto | Nombre_Etapa | Estado
1         | 1           | Planificación | Completado
2         | 1           | Desarrollo    | En ejecución
```

## ✅ **Verificación**

1. ✅ Google Sheet público
2. ✅ ID correcto en script.js
3. ✅ Hojas con nombres exactos
4. ✅ Columnas con nombres correctos
5. ✅ Datos en las hojas
6. ✅ Dashboard cargando datos reales 