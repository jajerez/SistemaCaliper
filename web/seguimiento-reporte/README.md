# Dashboard - Módulo 3: Seguimiento y Reporte

## 🚀 **Nuevas Funcionalidades Implementadas**

### **✨ Alertas Inteligentes**
- **Detección automática de retrasos**: Identifica hitos retrasados más de 7 días
- **Alertas de vencimiento**: Notifica hitos que vencen en los próximos 5 días
- **Monitoreo de progreso**: Detecta proyectos sin progreso
- **Filtros avanzados**: Por tipo, prioridad y proyecto
- **Prioridades visuales**: Crítica (rojo), Urgente (naranja), Advertencia (azul)

### **🔍 Búsqueda en Tiempo Real**
- **Búsqueda global**: Encuentra proyectos, hitos y etapas instantáneamente
- **Filtrado inteligente**: Busca por nombre, empresa, estado y descripción
- **Debounce optimizado**: Reduce llamadas innecesarias al servidor
- **Interfaz intuitiva**: Campo de búsqueda con icono en el header

### **📊 Exportación de Datos**
- **Exportación CSV**: Descarga datos de cualquier vista actual
- **Formato optimizado**: Datos estructurados para análisis externo
- **Nombres automáticos**: Archivos con fecha y tipo de datos
- **Botón dedicado**: Acceso rápido desde el header

### **📈 Progreso Visual Mejorado**
- **Barras de progreso**: Visualización del avance de proyectos
- **Estados dinámicos**: Colores según el estado actual
- **Métricas actualizadas**: KPIs con datos reales
- **Indicadores de tiempo**: Días faltantes/retraso

## 📋 **Estructura de Datos**

### **Proyectos (Hoja: Proyectos)**
```javascript
{
    ID_Proyecto: 1,
    Nombre_Proyecto: 'Plataforma Bosque Nativo',
    Estado_Actual: 'En ejecución',
    Empresa_Consultora: 'INDATA',
    Fecha_Inicio_Proyecto: '2025-01-06',
    Duracion_Total_Semanas: 14,
    Semana_Actual: 6,
    Hito_Actual: 'Hito 2',
    Proximo_Hito: 'Hito 3',
    Fecha_Proximo_Hito: '2025-02-17',
    Dias_Faltantes: 5,
    Observaciones: 'En correcciones del 2° informe',
    Progreso_Porcentual: 42.8
}
```

### **Hitos (Hoja: Hitos)**
```javascript
{
    ID_Proyecto: 1,
    ID_Hito: 1,
    Descripcion_Hito: 'Informe de Avance 1',
    Semana_Entrega: 2,
    Fecha_Calculada: '2025-01-20',
    Estado: 'Aprobado',
    Fecha_Entrega_Real: '2025-01-19',
    Observaciones: 'Aprobado sin observaciones',
    Numero_Informe: 1,
    Fecha_Actualizacion: '2025-01-19',
    Dias_Retraso: -1
}
```

### **Etapas (Hoja: Etapas)**
```javascript
{
    ID_Etapa: 1,
    Nombre_Etapa: 'Planificación',
    Estado: 'Completado',
    Fecha_Inicio: '2025-01-06',
    Fecha_Fin: '2025-01-20',
    Responsable: 'Equipo CONAF',
    Observaciones: 'Etapa completada exitosamente',
    Progreso: 100
}
```

## 🎯 **Fórmulas de Google Sheets**

### **Cálculo de Semana Actual**
```
=SI(A2<>"";INT((HOY()-A2)/7)+1;"")
```

### **Cálculo de Hito Actual**
```
=SI(Y(A2<>"";C2<>"");BUSCARV(A2&"|"&C2;Hitos!A:C;3;FALSO);"")
```

### **Cálculo de Próximo Hito**
```
=SI(Y(A2<>"";C2<>"");BUSCARV(A2&"|"&(C2+1);Hitos!A:C;3;FALSO);"")
```

### **Cálculo de Fecha del Próximo Hito**
```
=SI(Y(A2<>"";I2<>"");BUSCARV(A2&"|"&I2;Hitos!A:E;5;FALSO);"")
```

### **Cálculo de Días Faltantes**
```
=SI(J2<>"";J2-HOY();"")
```

## 🎨 **Vistas del Dashboard**

### **1. Vista General (Overview)**
- **KPIs principales**: Total proyectos, en ejecución, hitos pendientes, alertas urgentes
- **Estado de proyectos**: Distribución por estado actual
- **Próximos hitos**: Lista de entregables próximos a vencer
- **Gráficos dinámicos**: Progreso y tendencias

### **2. Proyectos**
- **Lista completa**: Todos los proyectos con detalles
- **Filtros avanzados**: Por estado, empresa, progreso
- **Búsqueda en tiempo real**: Encuentra proyectos específicos
- **Exportación**: Descarga datos en CSV

### **3. Hitos**
- **Seguimiento detallado**: Todos los hitos con estados
- **Filtros múltiples**: Por proyecto, estado, fecha
- **Búsqueda inteligente**: Por descripción o estado
- **Alertas visuales**: Colores según urgencia

### **4. Etapas Mandante**
- **Control interno**: Etapas de gestión interna
- **Progreso visual**: Barras de progreso por etapa
- **Responsabilidades**: Asignación de responsables
- **Fechas críticas**: Inicio y fin de cada etapa

### **5. Alertas Inteligentes**
- **Detección automática**: Retrasos, vencimientos, falta de progreso
- **Priorización**: Crítica, Urgente, Advertencia
- **Filtros avanzados**: Por tipo, prioridad, proyecto
- **Acciones rápidas**: Enlaces a proyectos/hitos

### **6. Reportes**
- **Gráficos dinámicos**: Estado de proyectos, progreso de hitos
- **Métricas clave**: KPIs y tendencias
- **Exportación**: Reportes en diferentes formatos
- **Análisis temporal**: Evolución en el tiempo

## 🔧 **Configuración**

### **Instalación**
1. Descarga todos los archivos del dashboard
2. Abre `index.html` en tu navegador
3. Los datos se cargan automáticamente desde el mock

### **Integración con Google Sheets**
1. Configura las hojas según la estructura descrita
2. Aplica las fórmulas en las columnas correspondientes
3. Exporta los datos y reemplaza el mock en `script.js`
4. O configura la API de Google Sheets para datos en tiempo real

### **Personalización**
- **Colores**: Modifica las variables CSS en `styles.css`
- **Datos**: Actualiza el objeto `mockData` en `script.js`
- **Alertas**: Ajusta `alertConfig` para cambiar umbrales
- **Filtros**: Agrega nuevos filtros en las funciones correspondientes

## 📱 **Responsive Design**
- **Mobile-first**: Optimizado para dispositivos móviles
- **Tablet-friendly**: Interfaz adaptativa para tablets
- **Desktop**: Experiencia completa en pantallas grandes
- **Touch-friendly**: Botones y controles optimizados para touch

## 🚀 **Próximas Mejoras**
- **Notificaciones push**: Alertas en tiempo real
- **Sincronización automática**: Conexión directa con Google Sheets
- **Reportes avanzados**: Gráficos interactivos con D3.js
- **Dashboard ejecutivo**: Vista resumida para directivos
- **Integración con calendario**: Eventos automáticos en Google Calendar

## 📞 **Soporte**
Para consultas o mejoras, contacta al equipo de desarrollo.

---

**Versión**: 2.0 - Con alertas inteligentes y funcionalidades avanzadas
**Última actualización**: Enero 2025 