// Datos reales mejorados para el Módulo 3 - Seguimiento y Reporte
let mockData = {
    proyectos: [
        {
            ID_Proyecto: 1,
            Nombre_Proyecto: 'Propuesta de Manejo Forestal Sustentable y estudio de Mercados, Productos e Industria del Bosque Nativo en la Región de Los Ríos y Los Lagos',
            Estado_Actual: 'En ejecución',
            Empresa_Consultora: 'INDATA',
            Fecha_Inicio_Proyecto: '01/04/2025',
            Duracion_Total_Semanas: 40,
            Semana_Actual: 15,
            Hito_Actual: '2',
            Proximo_Hito: '3',
            Fecha_Proximo_Hito: '02/09/2025',
            Dias_Faltantes: 43,
            Observaciones: 'En correcciones del 2° informe',
            Progreso_Porcentual: 37.5
        },
        {
            ID_Proyecto: 2,
            Nombre_Proyecto: 'Sistema Informático de Reporte, Monitoreo y Gestión del Bosque Nativo',
            Estado_Actual: 'En licitación',
            Empresa_Consultora: '-',
            Fecha_Inicio_Proyecto: '',
            Duracion_Total_Semanas: 24,
            Semana_Actual: '',
            Hito_Actual: '',
            Proximo_Hito: 'Confección de TDRs',
            Fecha_Proximo_Hito: '',
            Dias_Faltantes: '',
            Observaciones: 'Confección de TDRs',
            Progreso_Porcentual: 0
        },
        {
            ID_Proyecto: 3,
            Nombre_Proyecto: 'No definido aún',
            Estado_Actual: 'En objetivos',
            Empresa_Consultora: '-',
            Fecha_Inicio_Proyecto: '',
            Duracion_Total_Semanas: '',
            Semana_Actual: '',
            Hito_Actual: '',
            Proximo_Hito: 'Determinación de objetivos',
            Fecha_Proximo_Hito: '',
            Dias_Faltantes: '',
            Observaciones: 'Determinación de objetivos',
            Progreso_Porcentual: 0
        },
        {
            ID_Proyecto: 4,
            Nombre_Proyecto: 'No definido aún',
            Estado_Actual: 'Solo enunciado',
            Empresa_Consultora: '-',
            Fecha_Inicio_Proyecto: '',
            Duracion_Total_Semanas: '',
            Semana_Actual: '',
            Hito_Actual: '',
            Proximo_Hito: 'Determinación de',
            Fecha_Proximo_Hito: '',
            Dias_Faltantes: '',
            Observaciones: 'Determinación de',
            Progreso_Porcentual: 0
        }
    ],
    hitos: [
        {
            ID_Proyecto: 1,
            ID_Hito: 1,
            Descripcion_Hito: 'Informe de Avance 1',
            Semana_Entrega: 2,
            Fecha_Calculada: '15/04/2025',
            Estado: 'Aprobado',
            Fecha_Entrega_Real: '14/07/2025',
            Observaciones: 'Aprobado sin observaciones',
            Numero_Informe: 1,
            Fecha_Actualizacion: '14/07/2025',
            Dias_Retraso: 90
        },
        {
            ID_Proyecto: 1,
            ID_Hito: 2,
            Descripcion_Hito: 'Informe de Avance 2',
            Semana_Entrega: 6,
            Fecha_Calculada: '13/05/2025',
            Estado: 'En corrección',
            Fecha_Entrega_Real: '01/07/2025',
            Observaciones: 'Rechazado - requiere correcciones',
            Numero_Informe: 2,
            Fecha_Actualizacion: '28/07/2025',
            Dias_Retraso: 49
        },
        {
            ID_Proyecto: 1,
            ID_Hito: 3,
            Descripcion_Hito: 'Informe de Avance 3',
            Semana_Entrega: 22,
            Fecha_Calculada: '02/09/2025',
            Estado: 'Pendiente',
            Fecha_Entrega_Real: '',
            Observaciones: '',
            Numero_Informe: 3,
            Fecha_Actualizacion: '',
            Dias_Retraso: 0
        },
        {
            ID_Proyecto: 1,
            ID_Hito: 4,
            Descripcion_Hito: 'Informe de Avance 4',
            Semana_Entrega: 26,
            Fecha_Calculada: '30/09/2025',
            Estado: 'Pendiente',
            Fecha_Entrega_Real: '',
            Observaciones: '',
            Numero_Informe: 4,
            Fecha_Actualizacion: '',
            Dias_Retraso: 0
        },
        {
            ID_Proyecto: 1,
            ID_Hito: 5,
            Descripcion_Hito: 'Informe de Avance 5',
            Semana_Entrega: 34,
            Fecha_Calculada: '25/11/2025',
            Estado: 'Pendiente',
            Fecha_Entrega_Real: '',
            Observaciones: '',
            Numero_Informe: 5,
            Fecha_Actualizacion: '',
            Dias_Retraso: 0
        },
        {
            ID_Proyecto: 1,
            ID_Hito: 6,
            Descripcion_Hito: 'Informe de Avance 6',
            Semana_Entrega: 40,
            Fecha_Calculada: '06/01/2026',
            Estado: 'Pendiente',
            Fecha_Entrega_Real: '',
            Observaciones: '',
            Numero_Informe: 6,
            Fecha_Actualizacion: '',
            Dias_Retraso: 0
        }
    ],
    etapas: [
        {
            ID_Etapa: 1,
            ID_Proyecto: 1,
            Nombre_Etapa: 'Planificación y Diseño',
            Estado: 'Completado',
            Fecha_Inicio: '01/04/2025',
            Fecha_Fin: '28/04/2025',
            Responsable: 'Equipo CONAF',
            Observaciones: 'Etapa completada exitosamente',
            Progreso: 100
        },
        {
            ID_Etapa: 2,
            ID_Proyecto: 1,
            Nombre_Etapa: 'Desarrollo Inicial',
            Estado: 'En ejecución',
            Fecha_Inicio: '29/04/2025',
            Fecha_Fin: '27/07/2025',
            Responsable: 'INDATA',
            Observaciones: 'En desarrollo del módulo principal',
            Progreso: 45
        },
        {
            ID_Etapa: 3,
            ID_Proyecto: 1,
            Nombre_Etapa: 'Pruebas y Validación',
            Estado: 'Pendiente',
            Fecha_Inicio: '28/07/2025',
            Fecha_Fin: '25/08/2025',
            Responsable: 'Equipo CONAF',
            Observaciones: 'A la espera de desarrollo',
            Progreso: 0
        },
        {
            ID_Etapa: 4,
            ID_Proyecto: 1,
            Nombre_Etapa: 'Implementación Final',
            Estado: 'Pendiente',
            Fecha_Inicio: '26/08/2025',
            Fecha_Fin: '02/09/2025',
            Responsable: 'Equipo CONAF',
            Observaciones: 'A la espera de pruebas',
            Progreso: 0
        }
    ]
};

// Función para cargar datos reales desde Google Sheets
async function loadRealData() {
    try {
        showLoading(true);
        showError(false);
        
        // URL de tu Google Sheet - REEMPLAZA CON TU ID REAL
        const sheetId = '1f2vGEVI0M4Mf2ivsxQ-G85o3Q67cOiCs1hIFP5p5_K0';
        const baseUrl = `https://docs.google.com/spreadsheets/d/${sheetId}/gviz/tq?tqx=out:csv`;
        
        // Usar proxy CORS para evitar problemas de CORS
        const corsProxy = 'https://cors-anywhere.herokuapp.com/';
        
        console.log('Intentando cargar datos desde Google Sheets...');
        
        // Cargar datos de Proyectos (Hoja 4)
        console.log('Cargando datos de Proyectos (Hoja 4)...');
        const proyectosResponse = await fetch(`${corsProxy}${baseUrl}&sheet=4`);
        if (!proyectosResponse.ok) {
            throw new Error(`Error HTTP: ${proyectosResponse.status} - ${proyectosResponse.statusText}`);
        }
        const proyectosText = await proyectosResponse.text();
        console.log('Datos de Proyectos recibidos:', proyectosText.substring(0, 200) + '...');
        const proyectosData = parseCSV(proyectosText);
        console.log('Proyectos parseados:', proyectosData.length, 'registros');
        
        // Cargar datos de Hitos (Hoja 5)
        console.log('Cargando datos de Hitos (Hoja 5)...');
        const hitosResponse = await fetch(`${corsProxy}${baseUrl}&sheet=5`);
        if (!hitosResponse.ok) {
            throw new Error(`Error HTTP: ${hitosResponse.status} - ${hitosResponse.statusText}`);
        }
        const hitosText = await hitosResponse.text();
        console.log('Datos de Hitos recibidos:', hitosText.substring(0, 200) + '...');
        const hitosData = parseCSV(hitosText);
        console.log('Hitos parseados:', hitosData.length, 'registros');
        
        // Cargar datos de Etapas (Hoja 6)
        console.log('Cargando datos de Etapas (Hoja 6)...');
        const etapasResponse = await fetch(`${corsProxy}${baseUrl}&sheet=6`);
        if (!etapasResponse.ok) {
            throw new Error(`Error HTTP: ${etapasResponse.status} - ${etapasResponse.statusText}`);
        }
        const etapasText = await etapasResponse.text();
        console.log('Datos de Etapas recibidos:', etapasText.substring(0, 200) + '...');
        const etapasData = parseCSV(etapasText);
        console.log('Etapas parseadas:', etapasData.length, 'registros');
        
        // Actualizar mockData con datos reales
        mockData = {
            proyectos: proyectosData,
            hitos: hitosData,
            etapas: etapasData
        };
        
        console.log('Datos actualizados exitosamente');
        showLoading(false);
        updateKPIs();
        loadOverviewData();
        
        // Mostrar mensaje de éxito
        const successMessage = document.createElement('div');
        successMessage.className = 'success-message';
        successMessage.textContent = '✅ Datos cargados exitosamente desde Google Sheets';
        document.body.appendChild(successMessage);
        setTimeout(() => successMessage.remove(), 3000);
        
    } catch (error) {
        console.error('Error cargando datos:', error);
        showError(true, `Error al cargar datos: ${error.message}`);
        showLoading(false);
        
        // Mostrar datos mock como fallback
        console.log('Usando datos mock como fallback...');
        
        // Mostrar mensaje informativo
        const infoMessage = document.createElement('div');
        infoMessage.className = 'info-message';
        infoMessage.innerHTML = `
            <strong>⚠️ Problema de CORS con Google Sheets</strong><br>
            Usando datos mock actualizados. Para conectar con datos reales:<br>
            1. Usa un servidor web (no archivo local)<br>
            2. O exporta CSV desde Google Sheets manualmente
        `;
        document.body.appendChild(infoMessage);
        setTimeout(() => infoMessage.remove(), 5000);
    }
}

// Función para parsear CSV
function parseCSV(csvText) {
    const lines = csvText.split('\n');
    const headers = lines[0].split(',').map(h => h.replace(/"/g, '').trim());
    const data = [];
    
    for (let i = 1; i < lines.length; i++) {
        if (lines[i].trim()) {
            const values = lines[i].split(',').map(v => v.replace(/"/g, '').trim());
            const row = {};
            headers.forEach((header, index) => {
                row[header] = values[index] || '';
            });
            data.push(row);
        }
    }
    
    return data;
}

// Función para cargar datos desde archivo CSV local (alternativa)
function loadDataFromCSV() {
    // Esta función se puede usar si prefieres exportar CSV desde Google Sheets
    // y cargarlos localmente
    const proyectosFile = document.getElementById('proyectos-file');
    const hitosFile = document.getElementById('hitos-file');
    const etapasFile = document.getElementById('etapas-file');
    
    if (proyectosFile && hitosFile && etapasFile) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const csvText = e.target.result;
            const data = parseCSV(csvText);
            // Actualizar mockData según el archivo
        };
        reader.readAsText(proyectosFile.files[0]);
    }
}

// Variables globales
let currentView = 'overview';
let filteredData = { ...mockData };
let alertFilters = {
    status: 'all',
    priority: 'all',
    project: 'all'
};

// Variables para gráficos
let projectStatusChart = null;
let milestoneProgressChart = null;

// Configuración de alertas inteligentes
const alertConfig = {
    diasRetrasoCritico: 7,
    diasRetrasoAdvertencia: 3,
    diasProximosVencimiento: 5
};

// Funciones principales
function init() {
    loadData();
    setupEventListeners();
}

function setupEventListeners() {
    // Navegación del sidebar
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const module = e.currentTarget.dataset.module;
            showModule(module);
        });
    });
}

function loadData() {
    showLoading(true);
    showError(false);
    
    // Usar datos mock actualizados (más confiable)
    console.log('Cargando datos mock actualizados...');
    
    setTimeout(() => {
        updateKPIs();
        loadOverviewData();
        showLoading(false);
        updateLastUpdate();
        showError(false);
        
        // Mostrar mensaje de estado
        const statusMessage = document.createElement('div');
        statusMessage.className = 'success-message';
        statusMessage.textContent = '✅ Dashboard cargado con datos mock actualizados';
        document.body.appendChild(statusMessage);
        setTimeout(() => statusMessage.remove(), 3000);
    }, 500);
}

function showLoading(show) {
    const loading = document.getElementById('loading');
    const error = document.getElementById('error');
    
    if (show) {
        loading.classList.remove('hidden');
        error.classList.add('hidden');
        hideAllViews();
    } else {
        loading.classList.add('hidden');
    }
}

function showError(show, message = 'Error al cargar datos') {
    const error = document.getElementById('error');
    const errorMessage = document.getElementById('error-message');
    
    if (show) {
        error.classList.remove('hidden');
        errorMessage.textContent = message;
    } else {
        error.classList.add('hidden');
    }
}

function updateKPIs() {
    // Total proyectos
    document.getElementById('total-proyectos').textContent = mockData.proyectos.length;
    
    // Proyectos en ejecución
    const proyectosEjecucion = mockData.proyectos.filter(p => p.Estado_Actual === 'En ejecución').length;
    document.getElementById('proyectos-ejecucion').textContent = proyectosEjecucion;
    
    // Hitos pendientes
    const hitosPendientes = mockData.hitos.filter(h => h.Estado === 'Pendiente').length;
    document.getElementById('hitos-pendientes').textContent = hitosPendientes;
    
    // Alertas urgentes (hitos próximos a vencer)
    const alertasUrgentes = mockData.hitos.filter(h => {
        if (h.Estado === 'Pendiente' && h.Fecha_Calculada) {
            const fechaHito = new Date(h.Fecha_Calculada);
            const hoy = new Date();
            const diasFaltantes = Math.ceil((fechaHito - hoy) / (1000 * 60 * 60 * 24));
            return diasFaltantes <= 7 && diasFaltantes > 0;
        }
        return false;
    }).length;
    document.getElementById('alertas-urgentes').textContent = alertasUrgentes;
}

function updateLastUpdate() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('es-ES', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
}

function showModule(moduleName) {
    // Ocultar todas las vistas
    hideAllViews();
    
    // Mostrar la vista seleccionada
    const view = document.getElementById(`${moduleName}-view`);
    if (view) {
        view.classList.remove('hidden');
    }
    
    // Actualizar navegación
    updateNavigation(moduleName);
    
    // Cargar datos específicos del módulo
    switch (moduleName) {
        case 'overview':
            loadOverviewData();
            break;
        case 'projects':
            loadProjectsData();
            break;
        case 'milestones':
            loadMilestonesData();
            break;
        case 'stages':
            loadStagesData();
            break;
        case 'alerts':
            loadAlertsData();
            break;
        case 'reports':
            loadReportsData();
            break;
    }
}

function hideAllViews() {
    const views = document.querySelectorAll('.module-view');
    views.forEach(view => view.classList.add('hidden'));
}

function updateNavigation(activeModule) {
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.dataset.module === activeModule) {
            link.classList.add('active');
        }
    });
}

function loadOverviewData() {
    // Cargar estado de proyectos
    loadProjectStatusOverview();
    
    // Cargar próximos hitos
    loadUpcomingMilestones();
}

function loadProjectStatusOverview() {
    const container = document.getElementById('project-status-overview');
    container.innerHTML = '';
    
    mockData.proyectos.forEach(proyecto => {
        const card = document.createElement('div');
        card.className = `status-card ${getStatusClass(proyecto.Estado_Actual)}`;
        
        const statusClass = getStatusClass(proyecto.Estado_Actual);
        const statusText = getStatusText(proyecto.Estado_Actual);
        
        card.innerHTML = `
            <h4>${proyecto.Nombre_Proyecto}</h4>
            <p><strong>Empresa:</strong> ${proyecto.Empresa_Consultora}</p>
            <p><strong>Estado:</strong> ${proyecto.Estado_Actual}</p>
            ${proyecto.Hito_Actual ? `<p><strong>Hito Actual:</strong> ${proyecto.Hito_Actual}</p>` : ''}
            ${proyecto.Semana_Actual && proyecto.Duracion_Total_Semanas ? `<p><strong>Semanas transcurridas:</strong> ${proyecto.Semana_Actual} de ${proyecto.Duracion_Total_Semanas}</p>` : ''}
            ${proyecto.Fecha_Proximo_Hito ? `<p><strong>Fecha de término del proyecto:</strong> ${proyecto.Fecha_Proximo_Hito}</p>` : ''}
            <span class="status-badge ${statusClass}">${statusText}</span>
        `;
        
        container.appendChild(card);
    });
}

function loadUpcomingMilestones() {
    const container = document.getElementById('upcoming-milestones');
    container.innerHTML = '';
    
    // Obtener próximos hitos (próximos 30 días)
    const upcomingMilestones = mockData.hitos.filter(hito => {
        if (hito.Estado === 'Pendiente' && hito.Fecha_Calculada) {
            const fechaHito = new Date(hito.Fecha_Calculada);
            const hoy = new Date();
            const diasFaltantes = Math.ceil((fechaHito - hoy) / (1000 * 60 * 60 * 24));
            return diasFaltantes <= 30 && diasFaltantes > 0;
        }
        return false;
    }).sort((a, b) => new Date(a.Fecha_Calculada) - new Date(b.Fecha_Calculada));
    
    upcomingMilestones.forEach(hito => {
        const proyecto = mockData.proyectos.find(p => p.ID_Proyecto === hito.ID_Proyecto);
        const fechaHito = new Date(hito.Fecha_Calculada);
        const hoy = new Date();
        const diasFaltantes = Math.ceil((fechaHito - hoy) / (1000 * 60 * 60 * 24));
        
        const card = document.createElement('div');
        card.className = `milestone-card ${diasFaltantes <= 7 ? 'urgent' : ''}`;
        
        const descripcionCompleta = `${hito.Descripcion_Hito} - Proyecto ${hito.ID_Proyecto} - Avance ${hito.Numero_Informe}`;
        
        card.innerHTML = `
            <h4>${descripcionCompleta}</h4>
            <p><strong>Proyecto:</strong> ${proyecto.Nombre_Proyecto}</p>
            <p><strong>Fecha:</strong> <span class="milestone-date ${diasFaltantes <= 7 ? 'urgent' : ''}">${hito.Fecha_Calculada}</span></p>
            <p><strong>Días faltantes:</strong> ${diasFaltantes} días</p>
        `;
        
        container.appendChild(card);
    });
}

function loadProjectsData() {
    const container = document.getElementById('projects-list');
    container.innerHTML = '';
    
    mockData.proyectos.forEach(proyecto => {
        const card = document.createElement('div');
        card.className = 'project-card';
        
        card.innerHTML = `
            <h3>${proyecto.Nombre_Proyecto}</h3>
            <div class="project-info">
                <div class="project-info-item">
                    <span class="project-info-label">Estado:</span>
                    <span class="project-info-value">${proyecto.Estado_Actual}</span>
                </div>
                <div class="project-info-item">
                    <span class="project-info-label">Empresa:</span>
                    <span class="project-info-value">${proyecto.Empresa_Consultora}</span>
                </div>
                ${proyecto.Fecha_Inicio_Proyecto ? `
                <div class="project-info-item">
                    <span class="project-info-label">Fecha Inicio:</span>
                    <span class="project-info-value">${proyecto.Fecha_Inicio_Proyecto}</span>
                </div>
                ` : ''}
                ${proyecto.Duracion_Total_Semanas ? `
                <div class="project-info-item">
                    <span class="project-info-label">Duración:</span>
                    <span class="project-info-value">${proyecto.Duracion_Total_Semanas} semanas</span>
                </div>
                ` : ''}
                ${proyecto.Semana_Actual ? `
                <div class="project-info-item">
                    <span class="project-info-label">Semana Actual:</span>
                    <span class="project-info-value">${proyecto.Semana_Actual}</span>
                </div>
                ` : ''}
                ${proyecto.Hito_Actual ? `
                <div class="project-info-item">
                    <span class="project-info-label">Hito Actual:</span>
                    <span class="project-info-value">${proyecto.Hito_Actual}</span>
                </div>
                ` : ''}
                ${proyecto.Semana_Actual && proyecto.Duracion_Total_Semanas ? `
                <div class="project-info-item">
                    <span class="project-info-label">Semanas transcurridas:</span>
                    <span class="project-info-value">${proyecto.Semana_Actual} de ${proyecto.Duracion_Total_Semanas}</span>
                </div>
                ` : ''}
                ${proyecto.Fecha_Proximo_Hito ? `
                <div class="project-info-item">
                    <span class="project-info-label">Fecha de término del proyecto:</span>
                    <span class="project-info-value">${proyecto.Fecha_Proximo_Hito}</span>
                </div>
                ` : ''}
                ${proyecto.Fecha_Proximo_Hito ? `
                <div class="project-info-item">
                    <span class="project-info-label">Fecha de término del proyecto:</span>
                    <span class="project-info-value">${proyecto.Fecha_Proximo_Hito}</span>
                </div>
                ` : ''}
            </div>
            ${proyecto.Observaciones ? `
            <div style="margin-top: 12px; padding: 12px; background: #f5f5f5; border-radius: 4px;">
                <strong>Observaciones:</strong> ${proyecto.Observaciones}
            </div>
            ` : ''}
        `;
        
        container.appendChild(card);
    });
}

function loadMilestonesData() {
    const container = document.getElementById('milestones-list');
    container.innerHTML = '';
    
    // Cargar opciones del filtro de proyectos
    loadProjectFilter();
    
    // Mostrar todos los hitos
    displayMilestones(mockData.hitos);
}

function loadProjectFilter() {
    const filter = document.getElementById('project-filter');
    filter.innerHTML = '<option value="">Todos los proyectos</option>';
    
    mockData.proyectos.forEach(proyecto => {
        const option = document.createElement('option');
        option.value = proyecto.ID_Proyecto;
        option.textContent = proyecto.Nombre_Proyecto;
        filter.appendChild(option);
    });
}

function filterMilestones() {
    const projectFilter = document.getElementById('project-filter').value;
    const statusFilter = document.getElementById('status-filter').value;
    
    let filteredMilestones = mockData.hitos;
    
    if (projectFilter) {
        filteredMilestones = filteredMilestones.filter(h => h.ID_Proyecto == projectFilter);
    }
    
    if (statusFilter) {
        filteredMilestones = filteredMilestones.filter(h => h.Estado === statusFilter);
    }
    
    displayMilestones(filteredMilestones);
}

function displayMilestones(milestones) {
    const container = document.getElementById('milestones-list');
    container.innerHTML = '';
    
    milestones.forEach(hito => {
        const proyecto = mockData.proyectos.find(p => p.ID_Proyecto === hito.ID_Proyecto);
        
        const card = document.createElement('div');
        card.className = `milestone-item ${getMilestoneStatusClass(hito.Estado)}`;
        
        card.innerHTML = `
            <div class="milestone-header">
                <span class="milestone-title">${hito.Descripcion_Hito}</span>
                <span class="milestone-status ${getMilestoneStatusClass(hito.Estado)}">${hito.Estado}</span>
            </div>
            <div class="milestone-details">
                <div class="milestone-detail">
                    <span class="milestone-detail-label">Proyecto:</span>
                    <span class="milestone-detail-value">${proyecto.Nombre_Proyecto}</span>
                </div>
                <div class="milestone-detail">
                    <span class="milestone-detail-label">Semana:</span>
                    <span class="milestone-detail-value">${hito.Semana_Entrega}</span>
                </div>
                ${hito.Fecha_Calculada ? `
                <div class="milestone-detail">
                    <span class="milestone-detail-label">Fecha Calculada:</span>
                    <span class="milestone-detail-value">${hito.Fecha_Calculada}</span>
                </div>
                ` : ''}
                ${hito.Fecha_Entrega_Real ? `
                <div class="milestone-detail">
                    <span class="milestone-detail-label">Fecha Entrega:</span>
                    <span class="milestone-detail-value">${hito.Fecha_Entrega_Real}</span>
                </div>
                ` : ''}
                <div class="milestone-detail">
                    <span class="milestone-detail-label">Informe:</span>
                    <span class="milestone-detail-value">${hito.Numero_Informe}</span>
                </div>
            </div>
            ${hito.Observaciones ? `
            <div style="margin-top: 12px; padding: 8px; background: #f8f9fa; border-radius: 4px; font-size: 0.875rem;">
                <strong>Observaciones:</strong> ${hito.Observaciones}
            </div>
            ` : ''}
        `;
        
        container.appendChild(card);
    });
}

function loadStagesData() {
    const container = document.getElementById('stages-list');
    container.innerHTML = '';
    
    mockData.etapas.forEach(etapa => {
        const proyecto = mockData.proyectos.find(p => p.ID_Proyecto === etapa.ID_Proyecto);
        const nombreProyecto = proyecto ? proyecto.Nombre_Proyecto : 'Proyecto no encontrado';
        
        const card = document.createElement('div');
        card.className = 'stage-card';
        
        card.innerHTML = `
            <h4>${etapa.Nombre_Etapa} - ${nombreProyecto}</h4>
            <div class="stage-info">
                <div class="stage-info-item">
                    <span class="stage-info-label">Proyecto:</span>
                    <span class="stage-info-value">${nombreProyecto}</span>
                </div>
                <div class="stage-info-item">
                    <span class="stage-info-label">Etapa:</span>
                    <span class="stage-info-value">${etapa.Nombre_Etapa}</span>
                </div>
                <div class="stage-info-item">
                    <span class="stage-info-label">Estado:</span>
                    <span class="stage-info-value">${etapa.Estado}</span>
                </div>
                <div class="stage-info-item">
                    <span class="stage-info-label">Responsable:</span>
                    <span class="stage-info-value">${etapa.Responsable}</span>
                </div>
                ${etapa.Fecha_Inicio ? `
                <div class="stage-info-item">
                    <span class="stage-info-label">Fecha Inicio:</span>
                    <span class="stage-info-value">${etapa.Fecha_Inicio}</span>
                </div>
                ` : ''}
                ${etapa.Fecha_Fin ? `
                <div class="stage-info-item">
                    <span class="stage-info-label">Fecha Fin:</span>
                    <span class="stage-info-value">${etapa.Fecha_Fin}</span>
                </div>
                ` : ''}
                <div class="stage-info-item">
                    <span class="stage-info-label">Progreso:</span>
                    <span class="stage-info-value">${etapa.Progreso}%</span>
                </div>
            </div>
            ${etapa.Observaciones ? `
            <div style="margin-top: 12px; padding: 8px; background: #f8f9fa; border-radius: 4px; font-size: 0.875rem;">
                <strong>Observaciones:</strong> ${etapa.Observaciones}
            </div>
            ` : ''}
        `;
        
        container.appendChild(card);
    });
}

function loadAlertsData() {
    const container = document.getElementById('alerts-container');
    if (!container) return;
    
    // Usar las alertas inteligentes
    const alerts = generateIntelligentAlerts();
    displayAlerts(alerts);
}

function loadReportsData() {
    // Crear gráfico de estado de proyectos
    createProjectStatusChart();
    
    // Crear gráfico de progreso de hitos
    createMilestoneProgressChart();
    
    // Crear gráficos de progreso por proyecto
    createProjectProgressCharts();
}

function createProjectStatusChart() {
    const ctx = document.getElementById('project-status-chart');
    if (!ctx) return;
    
    // Destruir gráfico anterior si existe
    if (projectStatusChart) {
        projectStatusChart.destroy();
    }
    
    // Calcular datos para el gráfico
    const statusCounts = {};
    mockData.proyectos.forEach(proyecto => {
        const status = proyecto.Estado_Actual;
        statusCounts[status] = (statusCounts[status] || 0) + 1;
    });
    
    const labels = Object.keys(statusCounts);
    const data = Object.values(statusCounts);
    
    projectStatusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    '#388e3c', // En ejecución
                    '#f57c00', // En licitación
                    '#0288d1', // En objetivos
                    '#d32f2f'  // Cerrado
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 12
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Estado de Proyectos',
                    font: {
                        size: 14
                    }
                }
            }
        }
    });
}

function createMilestoneProgressChart() {
    const ctx = document.getElementById('milestone-progress-chart');
    if (!ctx) return;
    
    // Destruir gráfico anterior si existe
    if (milestoneProgressChart) {
        milestoneProgressChart.destroy();
    }
    
    // Calcular datos para el gráfico
    const statusCounts = {};
    mockData.hitos.forEach(hito => {
        const status = hito.Estado;
        statusCounts[status] = (statusCounts[status] || 0) + 1;
    });
    
    const labels = Object.keys(statusCounts);
    const data = Object.values(statusCounts);
    
    milestoneProgressChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Cantidad de Hitos',
                data: data,
                backgroundColor: [
                    '#0288d1', // Pendiente
                    '#f57c00', // En proceso
                    '#388e3c', // Entregado
                    '#f57c00', // En revisión
                    '#d32f2f', // En corrección
                    '#388e3c'  // Aprobado
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Progreso de Hitos por Estado',
                    font: {
                        size: 14
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
}

function createProjectProgressCharts() {
    // Crear contenedor para gráficos de proyectos
    const container = document.getElementById('project-progress-charts');
    if (!container) {
        console.log('Contenedor project-progress-charts no encontrado');
        return;
    }
    
    container.innerHTML = '';
    
    // Filtrar solo proyectos en ejecución
    const proyectosEjecucion = mockData.proyectos.filter(p => {
        console.log(`Proyecto ${p.ID_Proyecto}: Estado="${p.Estado_Actual}", Duracion="${p.Duracion_Total_Semanas}", Semana="${p.Semana_Actual}"`);
        return p.Estado_Actual === 'En ejecución' && 
               p.Duracion_Total_Semanas && 
               p.Semana_Actual;
    });
    
    console.log('Proyectos en ejecución encontrados:', proyectosEjecucion.length);
    console.log('Proyectos:', proyectosEjecucion);
    
    if (proyectosEjecucion.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No hay proyectos en ejecución con datos de progreso disponibles.</p>';
        return;
    }
    
    proyectosEjecucion.forEach(proyecto => {
        const chartContainer = document.createElement('div');
        chartContainer.className = 'project-chart-container';
        chartContainer.innerHTML = `
            <h3>Progreso del Proyecto ${proyecto.ID_Proyecto}: ${proyecto.Nombre_Proyecto}</h3>
            <div style="position: relative; height: 200px;">
                <canvas id="project-${proyecto.ID_Proyecto}-chart"></canvas>
            </div>
        `;
        container.appendChild(chartContainer);
        
        // Calcular progreso
        const progreso = (proyecto.Semana_Actual / proyecto.Duracion_Total_Semanas) * 100;
        
        // Crear gráfico de progreso
        const ctx = document.getElementById(`project-${proyecto.ID_Proyecto}-chart`);
        if (ctx) {
            // Esperar un poco para que el canvas se renderice
            setTimeout(() => {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Completado', 'Pendiente'],
                        datasets: [{
                            data: [progreso, 100 - progreso],
                            backgroundColor: ['#388e3c', '#e0e0e0'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        size: 10
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: `Progreso: ${progreso.toFixed(1)}%`,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                });
            }, 100);
        }
    });
}

// Funciones auxiliares
function getStatusClass(status) {
    switch (status) {
        case 'En ejecución': return 'ejecucion';
        case 'En licitación': return 'licitacion';
        case 'En objetivos': return 'objetivos';
        default: return '';
    }
}

function getStatusText(status) {
    switch (status) {
        case 'En ejecución': return 'En Ejecución';
        case 'En licitación': return 'En Licitación';
        case 'En objetivos': return 'En Objetivos';
        default: return status;
    }
}

function getMilestoneStatusClass(status) {
    switch (status) {
        case 'Pendiente': return 'pendiente';
        case 'En proceso': return 'en-proceso';
        case 'Entregado': return 'entregado';
        case 'En revisión': return 'en-revision';
        case 'En corrección': return 'en-correccion';
        case 'Aprobado': return 'aprobado';
        default: return '';
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content');
    
    sidebar.classList.toggle('open');
    mainContent.classList.toggle('sidebar-open');
}

// Nuevas funcionalidades avanzadas
function generateIntelligentAlerts() {
    const alerts = [];
    
    // Alertas por días de retraso
    mockData.hitos.forEach(hito => {
        if (hito.Estado === 'Pendiente' && hito.Dias_Retraso > 0) {
            const proyecto = mockData.proyectos.find(p => p.ID_Proyecto === hito.ID_Proyecto);
            alerts.push({
                type: 'retraso',
                priority: hito.Dias_Retraso > alertConfig.diasRetrasoCritico ? 'crítica' : 'advertencia',
                message: `Hito "${hito.Descripcion_Hito} - Proyecto ${hito.ID_Proyecto} - Avance ${hito.Numero_Informe}" retrasado ${hito.Dias_Retraso} días`,
                project: hito.ID_Proyecto,
                date: hito.Fecha_Calculada
            });
        }
    });
    
    // Alertas por próximos vencimientos
    mockData.hitos.forEach(hito => {
        if (hito.Estado === 'Pendiente' && hito.Dias_Retraso <= alertConfig.diasProximosVencimiento && hito.Dias_Retraso > 0) {
            const proyecto = mockData.proyectos.find(p => p.ID_Proyecto === hito.ID_Proyecto);
            alerts.push({
                type: 'vencimiento',
                priority: 'urgente',
                message: `Hito "${hito.Descripcion_Hito} - Proyecto ${hito.ID_Proyecto} - Avance ${hito.Numero_Informe}" vence en ${Math.abs(hito.Dias_Retraso)} días`,
                project: hito.ID_Proyecto,
                date: hito.Fecha_Calculada
            });
        }
    });
    
    // Alertas por proyectos sin progreso
    mockData.proyectos.forEach(proyecto => {
        if (proyecto.Progreso_Porcentual === 0 && proyecto.Estado_Actual !== 'En objetivos') {
            alerts.push({
                type: 'progreso',
                priority: 'advertencia',
                message: `Proyecto "${proyecto.Nombre_Proyecto}" sin progreso`,
                project: proyecto.ID_Proyecto,
                date: new Date().toISOString().split('T')[0]
            });
        }
    });
    
    return alerts;
}

function filterAlerts() {
    const statusFilter = document.getElementById('alertStatusFilter')?.value || 'all';
    const priorityFilter = document.getElementById('priorityFilter')?.value || 'all';
    const projectFilter = document.getElementById('projectFilter')?.value || 'all';
    
    const alerts = generateIntelligentAlerts();
    let filteredAlerts = alerts;
    
    if (statusFilter !== 'all') {
        filteredAlerts = filteredAlerts.filter(alert => alert.type === statusFilter);
    }
    
    if (priorityFilter !== 'all') {
        filteredAlerts = filteredAlerts.filter(alert => alert.priority === priorityFilter);
    }
    
    if (projectFilter !== 'all') {
        filteredAlerts = filteredAlerts.filter(alert => alert.project == projectFilter);
    }
    
    displayAlerts(filteredAlerts);
}

function displayAlerts(alerts) {
    const container = document.getElementById('alerts-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (alerts.length === 0) {
        container.innerHTML = '<p class="no-data">No hay alertas que mostrar</p>';
        return;
    }
    
    alerts.forEach(alert => {
        const alertElement = document.createElement('div');
        alertElement.className = `alert-item ${alert.priority}`;
        alertElement.innerHTML = `
            <div class="alert-header">
                <span class="alert-type">${getAlertTypeText(alert.type)}</span>
                <span class="alert-priority ${alert.priority}">${getPriorityText(alert.priority)}</span>
            </div>
            <div class="alert-message">${alert.message}</div>
            <div class="alert-footer">
                <span class="alert-date">${formatDate(alert.date)}</span>
                <span class="alert-project">Proyecto ${alert.project}</span>
            </div>
        `;
        container.appendChild(alertElement);
    });
}

function getAlertTypeText(type) {
    const types = {
        'retraso': 'Retraso',
        'vencimiento': 'Vencimiento',
        'progreso': 'Progreso'
    };
    return types[type] || type;
}

function getPriorityText(priority) {
    const priorities = {
        'crítica': 'Crítica',
        'urgente': 'Urgente',
        'advertencia': 'Advertencia'
    };
    return priorities[priority] || priority;
}

function handleSearch(event) {
    const searchTerm = event.target.value.toLowerCase();
    const currentView = document.querySelector('.module-view:not(.hidden)').id;
    
    switch (currentView) {
        case 'projects-view':
            filterProjects(searchTerm);
            break;
        case 'milestones-view':
            filterMilestonesBySearch(searchTerm);
            break;
        case 'stages-view':
            filterStages(searchTerm);
            break;
    }
}

function filterProjects(searchTerm) {
    const filtered = mockData.proyectos.filter(proyecto => 
        proyecto.Nombre_Proyecto.toLowerCase().includes(searchTerm) ||
        proyecto.Empresa_Consultora.toLowerCase().includes(searchTerm) ||
        proyecto.Estado_Actual.toLowerCase().includes(searchTerm)
    );
    displayProjects(filtered);
}

function filterMilestonesBySearch(searchTerm) {
    const filtered = mockData.hitos.filter(hito => 
        hito.Descripcion_Hito.toLowerCase().includes(searchTerm) ||
        hito.Estado.toLowerCase().includes(searchTerm)
    );
    displayMilestones(filtered);
}

function filterStages(searchTerm) {
    const filtered = mockData.etapas.filter(etapa => 
        etapa.Nombre_Etapa.toLowerCase().includes(searchTerm) ||
        etapa.Responsable.toLowerCase().includes(searchTerm) ||
        etapa.Estado.toLowerCase().includes(searchTerm)
    );
    displayStages(filtered);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function exportData() {
    const currentView = document.querySelector('.module-view:not(.hidden)').id;
    let data = [];
    let filename = '';
    
    switch (currentView) {
        case 'projects-view':
            data = mockData.proyectos;
            filename = 'proyectos_seguimiento.csv';
            break;
        case 'milestones-view':
            data = mockData.hitos;
            filename = 'hitos_seguimiento.csv';
            break;
        case 'stages-view':
            data = mockData.etapas;
            filename = 'etapas_seguimiento.csv';
            break;
        case 'alerts-view':
            data = generateIntelligentAlerts();
            filename = 'alertas_seguimiento.csv';
            break;
        default:
            return;
    }
    
    const csvContent = convertToCSV(data);
    downloadCSV(csvContent, filename);
}

function convertToCSV(data) {
    if (data.length === 0) return '';
    
    const headers = Object.keys(data[0]);
    const csvRows = [headers.join(',')];
    
    data.forEach(row => {
        const values = headers.map(header => {
            const value = row[header];
            return typeof value === 'string' ? `"${value}"` : value;
        });
        csvRows.push(values.join(','));
    });
    
    return csvRows.join('\n');
}

function downloadCSV(content, filename) {
    const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES');
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', init); 