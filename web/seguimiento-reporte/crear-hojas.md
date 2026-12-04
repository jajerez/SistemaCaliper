# Crear Hojas para Módulo 3 - Seguimiento y Reporte

## 📊 Instrucciones para agregar hojas a tu Google Sheet

### **1. Hoja: "Proyectos"**

**Agregar nueva hoja llamada "Proyectos" con las siguientes columnas:**

| Columna | Encabezado | Tipo | Descripción |
|---------|------------|------|-------------|
| A | ID_Proyecto | Número | 1, 2, 3, 4... |
| B | Nombre_Proyecto | Texto | Nombre del proyecto |
| C | Estado_Actual | Texto | En ejecución/En licitación/En objetivos/Cerrado |
| D | Empresa_Consultora | Texto | Nombre de la empresa |
| E | Fecha_Inicio_Proyecto | Fecha | Fecha de inicio |
| F | Duracion_Total_Semanas | Número | Duración en semanas |
| G | Semana_Actual | Número | Semana actual del proyecto |
| H | Hito_Actual | Texto | Hito en el que está |
| I | Proximo_Hito | Texto | Próximo hito a entregar |
| J | Fecha_Proximo_Hito | Fecha | Fecha del próximo hito |
| K | Dias_Faltantes | Número | Días faltantes |
| L | Observaciones | Texto | Observaciones generales |

### **2. Hoja: "Hitos"**

**Agregar nueva hoja llamada "Hitos" con las siguientes columnas:**

| Columna | Encabezado | Tipo | Descripción |
|---------|------------|------|-------------|
| A | ID_Proyecto | Número | Referencia al proyecto (1, 2, 3, 4...) |
| B | ID_Hito | Número | Número del hito (1, 2, 3...) |
| C | Descripcion_Hito | Texto | Descripción del hito |
| D | Semana_Entrega | Número | Semana de entrega |
| E | Fecha_Calculada | Fecha | Fecha calculada automáticamente |
| F | Estado | Texto | Pendiente/En proceso/Entregado/En revisión/En corrección/Aprobado |
| G | Fecha_Entrega_Real | Fecha | Fecha real de entrega |
| H | Observaciones | Texto | Observaciones del hito |
| I | Numero_Informe | Número | Número del informe |
| J | Fecha_Actualizacion | Fecha | Fecha de última actualización |

### **3. Hoja: "Etapas_Mandante"**

**Agregar nueva hoja llamada "Etapas_Mandante" con las siguientes columnas:**

| Columna | Encabezado | Tipo | Descripción |
|---------|------------|------|-------------|
| A | ID_Proyecto | Número | Referencia al proyecto (1, 2, 3, 4...) |
| B | Etapa | Texto | Objetivos/Consulta/TDRs/Licitación/En ejecución/Cerrado |
| C | Fecha_Inicio | Fecha | Fecha de inicio de la etapa |
| D | Fecha_Estimada_Puesta_Marcha | Fecha | Fecha estimada de puesta en marcha |
| E | Estado_Actual | Texto | Estado actual de la etapa |
| F | Observaciones | Texto | Observaciones de la etapa |

## 🎯 Fórmulas Recomendadas

### **En hoja "Proyectos":**
- **Columna G (Semana_Actual)**: `=SI(E2<>"";ENTERO((HOY()-E2)/7);"")`
- **Columna J (Fecha_Proximo_Hito)**: `=SI(E2<>"";E2+(I2*7);"")`
- **Columna K (Dias_Faltantes)**: `=SI(J2<>"";J2-HOY();"")`

### **En hoja "Hitos":**
- **Columna E (Fecha_Calculada)**: `=BUSCARV(A2;Proyectos!A:E;5;FALSO)+(D2*7)`

## 📋 Datos de Ejemplo

### **Proyectos:**
```
1 | Plataforma Bosque Nativo | En ejecución | INDATA | 01/07/2025 | 14 | 6 | Hito 2 | Hito 3 | 15/08/2025 | 12 | En correcciones del 2° informe
2 | Sistema Dendroenergía | En licitación | - | - | 14 | - | - | TDRs | 25/07/2025 | 5 | Confección de TDRs
3 | Módulo Cartografía | En objetivos | - | - | - | - | - | - | - | - | Determinación de objetivos
4 | Módulo Inventarios | En objetivos | - | - | - | - | - | - | - | - | Determinación de objetivos
```

### **Hitos (para proyecto 1):**
```
1 | 1 | Informe de Avance 1 | 2 | 15/07/2025 | Aprobado | 14/07/2025 | Aprobado sin observaciones | 1 | 14/07/2025
1 | 2 | Informe de Avance 2 | 4 | 29/07/2025 | En corrección | 28/07/2025 | Rechazado - requiere correcciones | 2 | 28/07/2025
1 | 3 | Informe de Avance 3 | 6 | 12/08/2025 | Pendiente | - | - | 3 | -
1 | 4 | Informe de Avance 4 | 8 | 26/08/2025 | Pendiente | - | - | 4 | -
1 | 5 | Informe Final | 14 | 07/10/2025 | Pendiente | - | - | 5 | -
```

### **Etapas_Mandante:**
```
1 | En ejecución | 01/07/2025 | 07/10/2025 | En proceso | Proyecto activo
2 | TDRs | 15/07/2025 | 25/07/2025 | En proceso | Confección de términos de referencia
2 | Licitación | 25/07/2025 | 15/08/2025 | Pendiente | Licitación en 1 semana
3 | Objetivos | 01/08/2025 | - | En proceso | Determinación de objetivos
4 | Objetivos | 01/08/2025 | - | En proceso | Determinación de objetivos
```

## ✅ Pasos para crear las hojas:

1. **Abrir tu Google Sheet**
2. **Agregar 3 hojas nuevas** con los nombres especificados
3. **Copiar los encabezados** de cada tabla
4. **Aplicar las fórmulas** recomendadas
5. **Agregar datos de ejemplo** para probar
6. **Reemplazar con datos reales** cuando estés listo 