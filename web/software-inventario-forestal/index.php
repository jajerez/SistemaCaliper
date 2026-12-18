<?php
require_once dirname(__DIR__) . '/seo/landing_template.php';

renderCalyperSeoLanding([
    'lang'              => 'es',
    'og_locale'         => 'es_CL',
    'canonical'         => 'https://ahusa.cl/software-inventario-forestal/',
    'title'             => 'Software de Inventario Forestal Online | Sistema Calyper — OpenFields',
    'description'       => 'Valida y procesa inventarios forestales de plantaciones y bosques nativos multi-especie. Modelos DAP-Altura, Índice de Sitio, funciones de volumen y reportes Excel/PDF automáticos.',
    'keywords'          => 'software inventario forestal, procesamiento parcelas forestales, modelos DAP altura, indice de sitio forestal, ecuaciones de volumen madera, bosque nativo CONAF, ahusamiento, OpenFields Calyper',
    'offer_desc'        => 'Modo invitado gratuito con planillas demo reales y planes Profesional / Empresas.',
    'badge'             => 'OpenFields SpA · +2.000.000 ha procesadas en Latam',
    'h1'                => 'Software de Inventario Forestal para Plantaciones y Bosques Nativos',
    'lead'              => 'Sistema Calyper valida automáticamente tus planillas Excel de terreno, ajusta modelos DAP-Altura, evalúa Índice de Sitio y genera reportes estadísticos y gráficos PDF listos para gerencia y planes de manejo.',
    'cta_primary'       => 'Probar Calyper Gratis Ahora',
    'cta_secondary'     => 'Descargar Reportes Reales (.zip)',
    'cta_register'      => 'Crear Cuenta Gratis',
    'stats'             => [
        ['num' => '+2M ha', 'lbl' => 'Hectáreas procesadas'],
        ['num' => '9 Modelos', 'lbl' => 'Regresión DAP-Altura'],
        ['num' => '100% Web', 'lbl' => 'Excel + Gráficos PDF'],
    ],
    'features_title'    => 'Todo el flujo biométrico de tu inventario en una sola plataforma',
    'features_subtitle' => 'Diseñado por ingenieros forestales para consultoras, empresas madereras, universidades y equipos de terreno en toda Latinoamérica y España.',
    'features'          => [
        [
            'title' => 'Validación Automática de Datos de Terreno',
            'desc'  => 'Detecta errores de digitación en DAP, alturas totales, alturas de poda, coeficiente de esbeltez, filas en blanco y calidades de fuste antes de emitir resultados.',
        ],
        [
            'title' => 'Modelos de Altura (DAP-H) e Índice de Sitio',
            'desc'  => 'Evalúa hasta 9 modelos de regresión DAP-Altura por rodal y simula curvas de Índice de Sitio con ecuaciones personalizadas por especie y localidad.',
        ],
        [
            'title' => 'Multi-Especie: Plantaciones y Bosque Nativo',
            'desc'  => 'Soporta Pino radiata, Eucalipto (incluyendo monte bajo) y bosques nativos multi-especie con tus propias funciones de volumen en Modelos-Volumen.xlsx.',
        ],
        [
            'title' => 'Estadígrafos y Gráficos PDF Listos para Informes',
            'desc'  => 'Entrega un paquete ZIP con tablas de volumen, estadígrafos por parcela/rodal, validaciones y gráficos de regresiones listos para clientes o auditorías.',
        ],
        [
            'title' => 'Planillas DEMO y Formularios de Terreno Incluidos',
            'desc'  => 'Descarga bases Excel libres de macros con inventarios reales de ejemplo y funciones de volumen de Chile y Uruguay para probar el motor en minutos.',
        ],
        [
            'title' => 'Acceso Directo sin Instalación',
            'desc'  => 'Corre en la nube desde cualquier navegador con motor Python de alto rendimiento y respaldo de tu historial de procesos con tu cuenta.',
        ],
    ],
    'faq_title'         => 'Preguntas Frecuentes sobre Sistema Calyper',
    'faqs'              => [
        [
            'q' => '¿Puedo usar Sistema Calyper con especies y funciones de volumen de mi país?',
            'a' => 'Sí. Aunque incluye ejemplos validados para Chile y Uruguay, la planilla Modelos-Volumen.xlsx permite cargar ecuaciones de volumen propias para cualquier especie forestal del mundo.',
        ],
        [
            'q' => '¿Sirve tanto para plantaciones comerciales como para bosque nativo?',
            'a' => 'Sí. Calyper procesa plantaciones (Pino, Eucalipto, monte bajo) y bosques nativos o mixtos multi-especie en una misma corrida.',
        ],
        [
            'q' => '¿Necesito instalar software o macros en Excel?',
            'a' => 'No. Todo se ejecuta en la nube vía navegador web y todas las planillas Excel de trabajo están 100% libres de macros.',
        ],
    ],
    'cta_band_title'    => 'Empieza a validar y procesar tus inventarios hoy mismo',
    'cta_band_desc'     => 'Ingresa en modo invitado para explorar el motor con datos reales o crea tu cuenta gratuita para guardar tu historial de procesos.',
]);
