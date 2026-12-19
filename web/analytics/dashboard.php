<?php
/**
 * Dashboard Ejecutivo Interactivo (estilo Power BI) de Tráfico Mundial & SEO — Sistema Calyper (ahusa.cl)
 * Acceso EXCLUSIVO para: jcjerezt@openfields.cl y juanuco.jb@gmail.com
 */
require_once dirname(__DIR__) . '/auth/db.php';
require_once __DIR__ . '/auth_analytics.php';
require_once __DIR__ . '/schema.php';

$adminEmail = exigirAdminAnalitica($conn, false);
asegurarTablasAnalitica($conn);
$conn->close();
$isEmbed = isset($_GET['embed']) && $_GET['embed'] === '1';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Analítica Mundial y SEO — OpenFields Calyper</title>
    <link rel="icon" href="/iconos/Caliper_valida.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --bg: #f3f7f4;
            --surface: #ffffff;
            --forest: #0f3d24;
            --accent: #15803d;
            --accent-soft: #e6f6ec;
            --sky: #0369a1;
            --amber: #b45309;
            --ink: #112119;
            --muted: #52675c;
            --border: #d7e3dc;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            max-width: 100%;
            overflow-x: clip;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.5;
        }
        .topbar {
            background: var(--forest);
            color: #fff;
            padding: 14px 20px;
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.14);
        }
        .topbar-inner {
            max-width: 1320px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { height: 34px; background: #fff; border-radius: 8px; padding: 3px 6px; }
        .brand h1 { font-size: 1.05rem; font-weight: 800; line-height: 1.2; }
        .brand small { display: block; font-size: 0.74rem; opacity: 0.8; }
        .top-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .badge-admin {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 9px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-light { background: #fff; color: var(--forest); }
        .btn-ghost { background: rgba(255, 255, 255, 0.12); color: #fff; border-color: rgba(255, 255, 255, 0.25); }
        .btn-green { background: var(--accent); color: #fff; }
        .btn-outline { background: var(--surface); color: var(--ink); border-color: var(--border); }
        .btn-outline.active { background: var(--forest); color: #fff; border-color: var(--forest); }

        .wrap { width: 100%; max-width: 1320px; margin: 0 auto; padding: 20px; display: grid; gap: 16px; transition: opacity 0.15s; }
        .wrap > *, .grid-2 > *, .grid-equal > *, .grid-3 > *, .kpi-grid > * { min-width: 0; }
        .wrap.is-loading { opacity: 0.72; }
        .toolbar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .pill-group { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }

        /* Barra de filtros cruzados activos estilo Power BI */
        .active-filters-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            background: #eef8f1;
            border: 1px solid #a7dfc0;
            border-radius: 12px;
            padding: 9px 14px;
        }
        .active-filters-bar.visible { display: flex; }
        .filter-chips { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--forest);
            color: #fff;
            border-radius: 999px;
            padding: 4px 11px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }
        .filter-chip:hover { background: #14532d; }
        .clear-filters-btn {
            background: #fff;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.74rem;
            font-weight: 700;
            cursor: pointer;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
        }
        .kpi {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 2px 10px rgba(15, 61, 36, 0.03);
            transition: border-color 0.15s, transform 0.12s;
        }
        .kpi.clickable { cursor: pointer; }
        .kpi.clickable:hover { border-color: var(--accent); transform: translateY(-1px); }
        .kpi.selected { border-color: var(--accent); background: #f0fdf4; box-shadow: 0 0 0 2px rgba(21,128,61,0.18); }
        .kpi-label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 700; }
        .kpi-value { font-size: 1.7rem; font-weight: 800; color: var(--forest); margin: 4px 0 2px; line-height: 1.1; }
        .kpi-sub { font-size: 0.74rem; color: var(--muted); }

        .grid-2 { display: grid; grid-template-columns: 1.35fr 0.85fr; gap: 16px; }
        .grid-equal { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 2px 10px rgba(15, 61, 36, 0.03);
            min-width: 0;
            max-width: 100%;
        }
        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .card-head h2 { font-size: 0.96rem; font-weight: 800; color: var(--forest); }
        .card-head small { font-size: 0.74rem; color: var(--muted); }
        .hint-pill {
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--accent);
            background: var(--accent-soft);
            padding: 2px 8px;
            border-radius: 999px;
        }
        .chart-box { position: relative; height: 255px; width: 100%; max-width: 100%; min-width: 0; }
        .chart-box canvas { cursor: pointer; max-width: 100% !important; }

        .table-wrap { width: 100%; max-width: 100%; min-width: 0; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #edf2ef; }
        th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            font-weight: 700;
            background: #f8fbf9;
        }
        tr.clickable-row { cursor: pointer; transition: background 0.12s; }
        tr.clickable-row:hover td { background: #eff8f2; }
        tr.clickable-row.selected-row td { background: #dcfce7; font-weight: 700; }
        tr:hover td { background: #f8fbf9; }

        .tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            background: var(--accent-soft);
            color: var(--forest);
        }
        .tag-blue { background: #e0f2fe; color: #075985; }
        .tag-amber { background: #fef3c7; color: #92400e; }
        .tag-purple { background: #f3e8ff; color: #6b21a8; }
        .tag-gray { background: #eef2f0; color: #475569; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.75rem; }
        .search-input {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.8rem;
            min-width: 210px;
        }
        .seo-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 8px;
        }
        .seo-link-box {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            background: #f8fbf9;
            font-size: 0.78rem;
            min-width: 0;
            max-width: 100%;
        }
        .seo-link-box strong { display: block; color: var(--forest); margin-bottom: 4px; }
        .seo-link-box code {
            display: block;
            word-break: break-all;
            font-size: 0.72rem;
            color: var(--sky);
            margin-bottom: 6px;
        }
        .empty { text-align: center; padding: 24px; color: var(--muted); font-size: 0.85rem; }
        body.is-embed { background: transparent; }
        body.is-embed .topbar { display: none; }
        body.is-embed .wrap { max-width: 100%; padding: 6px 2px 16px; }
        @media (max-width: 1100px) {
            .kpi-grid { grid-template-columns: repeat(3, 1fr); }
            .grid-2, .grid-equal, .grid-3, .seo-links { grid-template-columns: 1fr; }
        }
        @media (max-width: 767.98px) {
            .wrap { padding: 10px; gap: 12px; }
            body.is-embed .wrap { padding: 4px 0 14px; gap: 12px; }
            .topbar { padding: 10px 12px; }
            .topbar-inner { gap: 8px; }
            .brand { gap: 9px; min-width: 0; }
            .brand img { height: 28px; flex-shrink: 0; }
            .brand h1 { font-size: 0.92rem; }
            .brand small { font-size: 0.69rem; }
            .top-actions { width: 100%; justify-content: space-between; gap: 6px; }
            .badge-admin { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.71rem; }

            .toolbar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px;
                gap: 10px;
                border-radius: 12px;
            }
            .pill-group { width: 100%; gap: 6px; }
            #rangeButtons { display: flex; flex-wrap: wrap; }
            #rangeButtons > span { width: 100%; margin-right: 0 !important; margin-bottom: 2px; }
            #rangeButtons .btn {
                flex: 1 1 auto;
                justify-content: center;
                min-height: 38px;
                padding: 6px 10px;
                font-size: 0.78rem;
            }
            .toolbar .pill-group:last-child {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .toolbar .pill-group:last-child .tag {
                grid-column: 1 / -1;
                text-align: center;
                padding: 5px 10px;
                white-space: normal;
                line-height: 1.3;
            }
            #botFilter {
                grid-column: 1 / -1;
                width: 100%;
                min-height: 42px;
                font-size: 16px;
                padding: 8px 10px;
            }
            #refreshBtn, #csvBtn {
                width: 100%;
                justify-content: center;
                min-height: 40px;
                padding: 8px 10px;
            }

            .active-filters-bar { padding: 10px 12px; gap: 8px; }
            .clear-filters-btn { width: 100%; text-align: center; min-height: 36px; }

            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .kpi { padding: 12px; border-radius: 12px; }
            .kpi-label { font-size: 0.68rem; }
            .kpi-value { font-size: 1.38rem; }
            .kpi-sub { font-size: 0.7rem; overflow-wrap: break-word; }

            .card { padding: 12px; border-radius: 12px; }
            .card-head { flex-direction: column; align-items: flex-start; gap: 6px; margin-bottom: 10px; }
            .card-head h2 { font-size: 0.9rem; }
            .chart-box { height: 220px !important; overflow: hidden; }
            .grid-3 .chart-box { height: 205px !important; }

            .search-input {
                width: 100%;
                min-width: 0;
                font-size: 16px;
                min-height: 40px;
                padding: 8px 10px;
            }
            table { font-size: 0.75rem; }
            th, td { padding: 7px 8px; }
            #tableRecent { min-width: 680px; }
            .seo-link-box { padding: 10px; }
            .seo-link-box code { font-size: 0.7rem; overflow-wrap: anywhere; }
            .seo-link-box .copy-btn { width: 100%; justify-content: center; min-height: 38px; }
        }
        @media (max-width: 420px) {
            .kpi-grid { gap: 8px; }
            .kpi { padding: 10px; }
            .kpi-value { font-size: 1.24rem; }
            .chart-box { height: 205px !important; }
            .grid-3 .chart-box { height: 195px !important; }
        }
    </style>
</head>
<body class="<?php echo $isEmbed ? 'is-embed' : ''; ?>">
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <img src="/imagenes/LogoOpenfields.png" alt="OpenFields">
                <div>
                    <h1>Analítica Mundial &amp; SEO — Sistema Calyper</h1>
                    <small>Panel interactivo privado OpenFields · ahusa.cl (MySQL en vivo)</small>
                </div>
            </div>
            <div class="top-actions">
                <span class="badge-admin"><?php echo htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="/index.php" class="btn btn-light">Volver a Calyper</a>
                <a href="/auth/logout.php" class="btn btn-ghost">Salir</a>
            </div>
        </div>
    </header>

    <main class="wrap" id="dashboardWrap">
        <!-- Barra de filtros principales -->
        <section class="toolbar">
            <div class="pill-group" id="rangeButtons">
                <span style="font-size:.76rem;font-weight:700;color:var(--muted);margin-right:4px;">Período:</span>
                <button class="btn btn-outline" data-range="today">Hoy</button>
                <button class="btn btn-outline" data-range="7d">7 días</button>
                <button class="btn btn-outline active" data-range="30d">30 días</button>
                <button class="btn btn-outline" data-range="90d">90 días</button>
                <button class="btn btn-outline" data-range="all">Todo</button>
            </div>
            <div class="pill-group">
                <span class="tag tag-gray" title="Se excluye únicamente el tráfico de las cuentas jcjerezt@openfields.cl y juanuco.jb@gmail.com; visitas anónimas y de otros usuarios se mantienen incluso desde la misma IP.">
                    Sin tráfico admin (solo prospectos)
                </span>
                <select id="botFilter" class="btn btn-outline" aria-label="Filtro de bots">
                    <option value="exclude">Solo personas (sin bots)</option>
                    <option value="include">Personas + Bots SEO/IA</option>
                    <option value="only">Solo Bots SEO / IA</option>
                </select>
                <button id="refreshBtn" class="btn btn-green">Actualizar</button>
                <a id="csvBtn" href="/analytics/api_stats.php?range=30d&bots=exclude&export=csv" class="btn btn-outline">Exportar CSV</a>
            </div>
        </section>

        <!-- Barra dinámica de filtros cruzados estilo Power BI -->
        <section class="active-filters-bar" id="activeFiltersBar" aria-live="polite">
            <div class="filter-chips" id="activeFilterChips"></div>
            <button type="button" class="clear-filters-btn" id="clearAllFiltersBtn">✕ Limpiar todos los filtros</button>
        </section>

        <!-- Tarjetas KPI -->
        <section class="kpi-grid">
            <div class="kpi">
                <div class="kpi-label">Visitas</div>
                <div class="kpi-value" id="kpiPageviews">—</div>
                <div class="kpi-sub" id="kpiRangeLabel">Cargando…</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Visitantes Únicos</div>
                <div class="kpi-value" id="kpiUniques">—</div>
                <div class="kpi-sub" id="kpiSessions">Sesiones: —</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Países Alcanzados</div>
                <div class="kpi-value" id="kpiCountries">—</div>
                <div class="kpi-sub">Alcance internacional</div>
            </div>
            <div class="kpi clickable" id="kpiCardOrganic" title="Clic para filtrar solo visitas de Buscadores Orgánicos">
                <div class="kpi-label">Buscadores + IA</div>
                <div class="kpi-value" id="kpiOrganicAi">—</div>
                <div class="kpi-sub">Clic para filtrar Orgánico</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Acciones Clave</div>
                <div class="kpi-value" id="kpiConversions">—</div>
                <div class="kpi-sub">Descargas, procesos, registros</div>
            </div>
            <div class="kpi clickable" id="kpiCardBots" title="Clic para alternar vista de Bots SEO/IA">
                <div class="kpi-label">Rastreo Bots SEO/IA</div>
                <div class="kpi-value" id="kpiBots">—</div>
                <div class="kpi-sub" id="kpiRegUsers">Otros usuarios activos: —</div>
            </div>
        </section>

        <!-- Gráficos Fila 1 -->
        <section class="grid-2">
            <div class="card">
                <div class="card-head">
                    <h2>Evolución Diaria del Tráfico</h2>
                    <span class="hint-pill">Clic en un día para filtrar</span>
                </div>
                <div class="chart-box"><canvas id="chartDaily"></canvas></div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h2>Canales de Adquisición</h2>
                    <span class="hint-pill">Clic en porción para filtrar</span>
                </div>
                <div class="chart-box"><canvas id="chartChannels"></canvas></div>
            </div>
        </section>

        <!-- Gráficos Fila 2 (3 segmentos interactivos: Audiencia, Dispositivos, Idiomas) -->
        <section class="grid-3">
            <div class="card">
                <div class="card-head">
                    <h2>Tipo de Visitante</h2>
                    <span class="hint-pill">Clic para filtrar</span>
                </div>
                <div class="chart-box" style="height:215px;"><canvas id="chartUserTypes"></canvas></div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h2>Dispositivos</h2>
                    <span class="hint-pill">Clic para filtrar</span>
                </div>
                <div class="chart-box" style="height:215px;"><canvas id="chartDevices"></canvas></div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h2>Idiomas del Navegador</h2>
                    <span class="hint-pill">Clic en barra para filtrar</span>
                </div>
                <div class="chart-box" style="height:215px;"><canvas id="chartLanguages"></canvas></div>
            </div>
        </section>

        <!-- Tablas Interactivas: Países y Páginas -->
        <section class="grid-equal">
            <div class="card">
                <div class="card-head">
                    <h2>Top Países del Mundo</h2>
                    <span class="hint-pill">Clic en país para filtrar</span>
                </div>
                <div class="table-wrap">
                    <table id="tableCountries">
                        <thead><tr><th>País</th><th>Visitas</th><th>Únicos</th><th>%</th></tr></thead>
                        <tbody><tr><td colspan="4" class="empty">Cargando…</td></tr></tbody>
                    </table>
                </div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h2>Top Páginas y Landings SEO</h2>
                    <span class="hint-pill">Clic en página para filtrar</span>
                </div>
                <div class="table-wrap">
                    <table id="tablePages">
                        <thead><tr><th>Página</th><th>Idioma</th><th>Visitas</th><th>Únicos</th></tr></thead>
                        <tbody><tr><td colspan="4" class="empty">Cargando…</td></tr></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Tablas Interactivas: Embudo de Eventos, Referrers y Bots -->
        <section class="grid-equal">
            <div class="card">
                <div class="card-head">
                    <h2>Embudo de Interacciones / Conversiones</h2>
                    <span class="hint-pill">Clic en evento para filtrar</span>
                </div>
                <div class="table-wrap">
                    <table id="tableEvents">
                        <thead><tr><th>Evento</th><th>Total</th><th>Únicos</th></tr></thead>
                        <tbody><tr><td colspan="3" class="empty">Cargando…</td></tr></tbody>
                    </table>
                </div>
            </div>
            <div class="card">
                <div class="card-head">
                    <h2>Top Orígenes (Referrers) y Campañas UTM</h2>
                    <span class="hint-pill">Clic en canal para filtrar</span>
                </div>
                <div class="table-wrap">
                    <table id="tableReferrers">
                        <thead><tr><th>Origen / Referrer</th><th>Canal</th><th>Visitas</th></tr></thead>
                        <tbody><tr><td colspan="3" class="empty">Cargando…</td></tr></tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h2>Rastreo de Motores de Búsqueda y Bots IA</h2>
                <small>Googlebot, Bingbot, GPTBot, PerplexityBot (indexación automática)</small>
            </div>
            <div class="table-wrap">
                <table id="tableBots">
                    <thead><tr><th>Bot / Motor</th><th>Hits</th><th>Páginas</th><th>Última visita</th></tr></thead>
                    <tbody><tr><td colspan="4" class="empty">Aún sin rastreos registrados en este período</td></tr></tbody>
                </table>
            </div>
        </section>

        <!-- Enlaces SEO listos para compartir y atraer tráfico -->
        <section class="card">
            <div class="card-head">
                <h2>Kit de Difusión Mundial (Enlaces SEO + UTM listos para compartir)</h2>
                <small>Compártelos en LinkedIn, OpenFields, YouTube o correos y mídelos aquí en vivo</small>
            </div>
            <div class="seo-links">
                <div class="seo-link-box">
                    <strong>Español (Chile · Latam · España)</strong>
                    <code>https://ahusa.cl/software-inventario-forestal/?utm_source=linkedin&amp;utm_medium=social&amp;utm_campaign=launch_es</code>
                    <button class="btn btn-outline copy-btn" data-copy="https://ahusa.cl/software-inventario-forestal/?utm_source=linkedin&utm_medium=social&utm_campaign=launch_es">Copiar enlace ES</button>
                </div>
                <div class="seo-link-box">
                    <strong>English (USA · Canada · Europe · Global)</strong>
                    <code>https://ahusa.cl/forest-inventory-software/?utm_source=linkedin&amp;utm_medium=social&amp;utm_campaign=launch_en</code>
                    <button class="btn btn-outline copy-btn" data-copy="https://ahusa.cl/forest-inventory-software/?utm_source=linkedin&utm_medium=social&utm_campaign=launch_en">Copy EN Link</button>
                </div>
                <div class="seo-link-box">
                    <strong>Português (Brasil · Portugal)</strong>
                    <code>https://ahusa.cl/software-inventario-florestal/?utm_source=linkedin&amp;utm_medium=social&amp;utm_campaign=launch_pt</code>
                    <button class="btn btn-outline copy-btn" data-copy="https://ahusa.cl/software-inventario-florestal/?utm_source=linkedin&utm_medium=social&utm_campaign=launch_pt">Copiar link PT</button>
                </div>
            </div>
            <p style="font-size:.78rem;color:var(--muted);margin-top:12px;">
                <strong>Siguiente paso SEO (2 minutos):</strong> registra <span class="mono">https://ahusa.cl</span> en <strong>Google Search Console</strong> y <strong>Bing Webmaster Tools</strong> enviando el mapa <span class="mono">https://ahusa.cl/sitemap.xml</span>. Si quieres activar también Google Analytics 4, solo agrega <span class="mono">GA4_MEASUREMENT_ID=G-TU_CODIGO</span> y <span class="mono">GSC_VERIFICATION_CODE=...</span> en <span class="mono">var_entorno.env</span>.
            </p>
        </section>

        <!-- Últimas visitas en vivo -->
        <section class="card">
            <div class="card-head">
                <h2>Últimas 60 Visitas y Eventos en Vivo</h2>
                <input type="search" id="liveSearch" class="search-input" placeholder="Buscar texto en la tabla…">
            </div>
            <div class="table-wrap">
                <table id="tableRecent">
                    <thead>
                        <tr>
                            <th>Fecha / Hora</th>
                            <th>País / Ciudad</th>
                            <th>Canal / Origen</th>
                            <th>Página</th>
                            <th>Evento</th>
                            <th>Dispositivo</th>
                            <th>Idioma</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody><tr><td colspan="8" class="empty">Cargando…</td></tr></tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        let currentRange = '30d';
        let currentBots = 'exclude';
        let recentCache = [];
        const charts = {};

        // Estado de filtros cruzados estilo Power BI
        const crossFilters = {
            channel: '',
            country: '',
            countryLabel: '',
            device: '',
            lang: '',
            page: '',
            event: '',
            date: '',
            user_type: '',
        };

        const EVENT_LABELS = {
            pageview: 'Visita a página',
            bot_crawl: 'Rastreo Bot SEO/IA',
            click_demo: 'Clic ¿Qué es Calyper?',
            download_examples: 'Descarga Reportes Reales',
            download_templates: 'Descarga Planillas Trabajo',
            download_manual: 'Descarga Manual PDF',
            download_forms: 'Descarga Form. Terreno',
            process_inventory: 'Procesar Inventario',
            calc_site_index: 'Calcular Índice Sitio',
            cta_enter_app: 'Ingresar a Calyper',
            login_click: 'Clic Login',
            register_click: 'Clic Registro',
            tab_switch: 'Cambio de pestaña',
        };

        const USER_TYPE_LABELS = {
            anonymous: 'Anónimo (Invitado)',
            registered: 'Otros usuarios registrados',
        };

        function esc(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function countryFlag(code) {
            const c = String(code || '').toUpperCase();
            if (!/^[A-Z]{2}$/.test(c) || c === 'XX' || c === 'LO') return '🌐';
            return String.fromCodePoint(...[...c].map(ch => 127397 + ch.charCodeAt(0)));
        }

        function channelBadge(channel) {
            if (channel === 'Orgánico (Buscador)') return '<span class="tag">Orgánico</span>';
            if (channel === 'IA / LLM') return '<span class="tag tag-purple">IA / LLM</span>';
            if (channel === 'Redes Sociales') return '<span class="tag tag-blue">Social</span>';
            if (channel === 'Campaña UTM') return '<span class="tag tag-amber">UTM</span>';
            return `<span class="tag tag-gray">${esc(channel || 'Directo')}</span>`;
        }

        function toggleCrossFilter(key, value, extraLabel = '') {
            if (!value) return;
            if (crossFilters[key] === value) {
                crossFilters[key] = '';
                if (key === 'country') crossFilters.countryLabel = '';
            } else {
                crossFilters[key] = value;
                if (key === 'country') crossFilters.countryLabel = extraLabel || value;
            }
            renderActiveFilterChips();
            loadStats();
        }

        function clearAllCrossFilters() {
            Object.keys(crossFilters).forEach(k => { crossFilters[k] = ''; });
            renderActiveFilterChips();
            loadStats();
        }

        function renderActiveFilterChips() {
            const bar = document.getElementById('activeFiltersBar');
            const container = document.getElementById('activeFilterChips');
            const labels = [
                { key: 'channel', title: 'Canal', val: crossFilters.channel },
                { key: 'country', title: 'País', val: crossFilters.country ? (crossFilters.countryLabel || crossFilters.country) : '' },
                { key: 'user_type', title: 'Visitante', val: crossFilters.user_type ? (USER_TYPE_LABELS[crossFilters.user_type] || crossFilters.user_type) : '' },
                { key: 'device', title: 'Dispositivo', val: crossFilters.device },
                { key: 'lang', title: 'Idioma', val: crossFilters.lang ? crossFilters.lang.toUpperCase() : '' },
                { key: 'page', title: 'Página', val: crossFilters.page },
                { key: 'event', title: 'Evento', val: crossFilters.event ? (EVENT_LABELS[crossFilters.event] || crossFilters.event) : '' },
                { key: 'date', title: 'Día', val: crossFilters.date },
            ].filter(item => item.val);

            document.getElementById('kpiCardOrganic').classList.toggle('selected', crossFilters.channel === 'Orgánico (Buscador)');
            document.getElementById('kpiCardBots').classList.toggle('selected', currentBots === 'only');

            if (!labels.length) {
                bar.classList.remove('visible');
                container.innerHTML = '';
                scheduleHeightSync();
                return;
            }

            bar.classList.add('visible');
            container.innerHTML =
                '<span style="font-size:.75rem;font-weight:700;color:var(--forest);">Filtros activos:</span>' +
                labels.map(l =>
                    `<button type="button" class="filter-chip" data-remove-filter="${esc(l.key)}" title="Quitar filtro">${esc(l.title)}: ${esc(l.val)} &times;</button>`
                ).join('');

            container.querySelectorAll('[data-remove-filter]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const k = btn.getAttribute('data-remove-filter');
                    crossFilters[k] = '';
                    if (k === 'country') crossFilters.countryLabel = '';
                    renderActiveFilterChips();
                    loadStats();
                });
            });
            scheduleHeightSync();
        }

        function buildQueryUrl(withCsv = false) {
            const params = new URLSearchParams({
                range: currentRange,
                bots: currentBots,
            });
            ['channel', 'country', 'device', 'lang', 'page', 'event', 'date', 'user_type'].forEach(k => {
                if (crossFilters[k]) params.set(k, crossFilters[k]);
            });
            if (withCsv) params.set('export', 'csv');
            return `/analytics/api_stats.php?${params.toString()}`;
        }

        function renderChart(id, type, data, options = {}, onItemClick = null) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (charts[id]) charts[id].destroy();
            charts[id] = new Chart(ctx, {
                type,
                data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: onItemClick
                        ? (_evt, elements) => {
                            if (elements && elements.length > 0) {
                                onItemClick(elements[0].index);
                            }
                        }
                        : undefined,
                    ...options,
                },
            });
        }

        let heightSyncTimer = null;
        function notifyParentHeight() {
            if (window.parent && window.parent !== window) {
                const wrapEl = document.getElementById('dashboardWrap');
                const measured = wrapEl
                    ? Math.ceil(wrapEl.getBoundingClientRect().height + 16)
                    : Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
                window.parent.postMessage({ type: 'caliperAnalyticsHeight', height: measured }, window.location.origin);
            }
        }
        function scheduleHeightSync(delay = 60) {
            if (heightSyncTimer) clearTimeout(heightSyncTimer);
            heightSyncTimer = setTimeout(notifyParentHeight, delay);
        }

        function renderRecentTable(filterText = '') {
            const q = filterText.trim().toLowerCase();
            const rows = q
                ? recentCache.filter(r => JSON.stringify(r).toLowerCase().includes(q))
                : recentCache;

            const tbody = document.querySelector('#tableRecent tbody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="8" class="empty">Sin registros para los filtros seleccionados.</td></tr>';
                setTimeout(notifyParentHeight, 60);
                return;
            }
            tbody.innerHTML = rows.map(r => {
                const place = `${countryFlag(r.country_code)} ${esc(r.country_name || 'Desconocido')}${r.city ? ' · ' + esc(r.city) : ''}`;
                const origin = r.utm_source
                    ? `${channelBadge(r.channel)} <span class="mono">${esc(r.utm_source)}${r.utm_campaign ? '/' + esc(r.utm_campaign) : ''}</span>`
                    : `${channelBadge(r.channel)} <span class="mono">${esc(r.referrer_host)}</span>`;
                const evLabel = EVENT_LABELS[r.event_type] || r.event_type;
                const dev = r.is_bot == 1 ? `🤖 ${esc(r.bot_name || 'Bot')}` : `${esc(r.device_type)} · ${esc(r.browser)}`;
                return `<tr>
                    <td class="mono">${esc(r.created_at)}</td>
                    <td>${place}</td>
                    <td>${origin}</td>
                    <td class="mono">${esc(r.page_path)}</td>
                    <td><span class="tag tag-gray">${esc(evLabel)}</span></td>
                    <td>${dev}</td>
                    <td class="mono">${esc(r.browser_lang || r.page_lang || '—')}</td>
                    <td>${r.username ? `<strong>${esc(r.username)}</strong>` : '<span style="color:var(--muted)">Anónimo</span>'}</td>
                </tr>`;
            }).join('');
            setTimeout(notifyParentHeight, 60);
        }

        async function loadStats() {
            const wrap = document.getElementById('dashboardWrap');
            wrap.classList.add('is-loading');
            document.getElementById('csvBtn').href = buildQueryUrl(true);

            try {
                const res = await fetch(buildQueryUrl(false), { credentials: 'same-origin' });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(data.error || 'Error cargando analítica');
                }

                const s = data.summary;
                document.getElementById('kpiPageviews').textContent = s.pageviews.toLocaleString('es-CL');
                document.getElementById('kpiUniques').textContent = s.uniqueVisitors.toLocaleString('es-CL');
                document.getElementById('kpiSessions').textContent = `Sesiones: ${s.sessions.toLocaleString('es-CL')}`;
                document.getElementById('kpiCountries').textContent = s.countriesCount.toLocaleString('es-CL');
                document.getElementById('kpiOrganicAi').textContent = s.organicAndAiVisits.toLocaleString('es-CL');
                document.getElementById('kpiConversions').textContent = s.conversions.toLocaleString('es-CL');
                document.getElementById('kpiBots').textContent = s.botCrawls.toLocaleString('es-CL');
                document.getElementById('kpiRegUsers').textContent = `Otros usuarios activos: ${s.registeredUsers.toLocaleString('es-CL')}`;
                document.getElementById('kpiRangeLabel').textContent = `${data.filters.startDate} → ${data.filters.endDate}`;

                // 1. Gráfico Diario (clic en día filtra por fecha)
                const dailyRows = data.daily || [];
                renderChart(
                    'chartDaily',
                    'line',
                    {
                        labels: dailyRows.map(d => d.date),
                        datasets: [
                            {
                                label: 'Visitas',
                                data: dailyRows.map(d => Number(d.pageviews)),
                                borderColor: '#15803d',
                                backgroundColor: 'rgba(21,128,61,0.12)',
                                fill: true,
                                tension: 0.3,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                            },
                            {
                                label: 'Visitantes Únicos',
                                data: dailyRows.map(d => Number(d.unique_visitors)),
                                borderColor: '#0369a1',
                                backgroundColor: 'rgba(3,105,161,0.08)',
                                fill: false,
                                tension: 0.3,
                                pointRadius: 3,
                            },
                        ],
                    },
                    {},
                    (idx) => {
                        const row = dailyRows[idx];
                        if (row && row.date) toggleCrossFilter('date', row.date);
                    }
                );

                // 2. Gráfico Canales (clic en porción filtra por canal)
                const channelRows = data.byChannel || [];
                const channelPalette = ['#15803d', '#0284c7', '#7c3aed', '#d97706', '#0f766e', '#64748b', '#dc2626'];
                renderChart(
                    'chartChannels',
                    'doughnut',
                    {
                        labels: channelRows.map(c => c.channel),
                        datasets: [{
                            data: channelRows.map(c => Number(c.visits)),
                            backgroundColor: channelRows.map((c, i) => channelPalette[i % channelPalette.length]),
                            borderWidth: channelRows.map(c => (crossFilters.channel === c.channel ? 4 : 1)),
                            borderColor: '#ffffff',
                        }],
                    },
                    { plugins: { legend: { position: 'bottom' } } },
                    (idx) => {
                        const row = channelRows[idx];
                        if (row && row.channel) toggleCrossFilter('channel', row.channel);
                    }
                );

                // 3. Gráfico Tipo de Visitante (Anónimo vs Otros usuarios registrados)
                const userTypeRows = data.byUserType || [];
                renderChart(
                    'chartUserTypes',
                    'doughnut',
                    {
                        labels: userTypeRows.map(u => USER_TYPE_LABELS[u.user_type] || u.user_type),
                        datasets: [{
                            data: userTypeRows.map(u => Number(u.visits)),
                            backgroundColor: ['#0f766e', '#2563eb'],
                            borderWidth: userTypeRows.map(u => (crossFilters.user_type === u.user_type ? 4 : 1)),
                            borderColor: '#ffffff',
                        }],
                    },
                    { plugins: { legend: { position: 'bottom' } } },
                    (idx) => {
                        const row = userTypeRows[idx];
                        if (row && row.user_type) toggleCrossFilter('user_type', row.user_type);
                    }
                );

                // 4. Gráfico Dispositivos (clic filtra por dispositivo)
                const deviceRows = data.byDevice || [];
                renderChart(
                    'chartDevices',
                    'doughnut',
                    {
                        labels: deviceRows.map(d => d.device_type),
                        datasets: [{
                            data: deviceRows.map(d => Number(d.visits)),
                            backgroundColor: ['#0f3d24', '#16a34a', '#0284c7', '#f59e0b'],
                            borderWidth: deviceRows.map(d => (crossFilters.device === d.device_type ? 4 : 1)),
                            borderColor: '#ffffff',
                        }],
                    },
                    { plugins: { legend: { position: 'bottom' } } },
                    (idx) => {
                        const row = deviceRows[idx];
                        if (row && row.device_type) toggleCrossFilter('device', row.device_type);
                    }
                );

                // 5. Gráfico Idiomas (clic en barra filtra por idioma)
                const langRows = data.byLanguage || [];
                renderChart(
                    'chartLanguages',
                    'bar',
                    {
                        labels: langRows.map(l => l.lang.toUpperCase()),
                        datasets: [{
                            label: 'Visitas',
                            data: langRows.map(l => Number(l.visits)),
                            backgroundColor: langRows.map(l => (crossFilters.lang === l.lang ? '#0369a1' : '#15803d')),
                            borderRadius: 6,
                        }],
                    },
                    { plugins: { legend: { display: false } } },
                    (idx) => {
                        const row = langRows[idx];
                        if (row && row.lang) toggleCrossFilter('lang', row.lang);
                    }
                );

                // 6. Tabla Países (clic en fila filtra por país)
                const totalCountryVisits = (data.byCountry || []).reduce((acc, r) => acc + Number(r.visits), 0) || 1;
                const tc = document.querySelector('#tableCountries tbody');
                tc.innerHTML = (data.byCountry || []).length
                    ? data.byCountry.map(r => {
                        const sel = crossFilters.country === r.country_code ? ' selected-row' : '';
                        return `<tr class="clickable-row${sel}" data-filter-country="${esc(r.country_code)}" data-filter-country-name="${esc(r.country_name)}">
                            <td>${countryFlag(r.country_code)} <strong>${esc(r.country_name)}</strong> <span class="mono">(${esc(r.country_code)})</span></td>
                            <td>${Number(r.visits).toLocaleString('es-CL')}</td>
                            <td>${Number(r.unique_visitors).toLocaleString('es-CL')}</td>
                            <td>${Math.round((Number(r.visits) / totalCountryVisits) * 100)}%</td>
                        </tr>`;
                    }).join('')
                    : '<tr><td colspan="4" class="empty">Sin visitas para este filtro.</td></tr>';
                tc.querySelectorAll('[data-filter-country]').forEach(tr => {
                    tr.addEventListener('click', () => {
                        toggleCrossFilter('country', tr.dataset.filterCountry, tr.dataset.filterCountryName);
                    });
                });

                // 7. Tabla Páginas (clic en fila filtra por página)
                const tp = document.querySelector('#tablePages tbody');
                tp.innerHTML = (data.byPage || []).length
                    ? data.byPage.map(r => {
                        const sel = crossFilters.page === r.page_path ? ' selected-row' : '';
                        return `<tr class="clickable-row${sel}" data-filter-page="${esc(r.page_path)}">
                            <td class="mono">${esc(r.page_path)}</td>
                            <td><span class="tag tag-gray">${esc((r.page_lang || 'es').toUpperCase())}</span></td>
                            <td>${Number(r.visits).toLocaleString('es-CL')}</td>
                            <td>${Number(r.unique_visitors).toLocaleString('es-CL')}</td>
                        </tr>`;
                    }).join('')
                    : '<tr><td colspan="4" class="empty">Sin datos para este filtro.</td></tr>';
                tp.querySelectorAll('[data-filter-page]').forEach(tr => {
                    tr.addEventListener('click', () => toggleCrossFilter('page', tr.dataset.filterPage));
                });

                // 8. Tabla Referrers (clic en fila filtra por canal)
                const trBody = document.querySelector('#tableReferrers tbody');
                const refRows = (data.byReferrer || []).map(r => {
                    const sel = crossFilters.channel === r.channel ? ' selected-row' : '';
                    return `<tr class="clickable-row${sel}" data-filter-channel="${esc(r.channel)}">
                        <td class="mono">${esc(r.referrer_host)}</td>
                        <td>${channelBadge(r.channel)}</td>
                        <td>${Number(r.visits).toLocaleString('es-CL')}</td>
                    </tr>`;
                });
                const utmRows = (data.byUtm || []).map(u => `<tr class="clickable-row" data-filter-channel="Campaña UTM">
                    <td class="mono">UTM: ${esc(u.utm_source || '-')} / ${esc(u.utm_campaign || '-')}</td>
                    <td><span class="tag tag-amber">Campaña</span></td>
                    <td>${Number(u.visits).toLocaleString('es-CL')}</td>
                </tr>`);
                trBody.innerHTML = [...utmRows, ...refRows].join('') || '<tr><td colspan="3" class="empty">Sin referrers para este filtro.</td></tr>';
                trBody.querySelectorAll('[data-filter-channel]').forEach(tr => {
                    tr.addEventListener('click', () => toggleCrossFilter('channel', tr.dataset.filterChannel));
                });

                // 9. Tabla Eventos (clic en fila filtra por evento)
                const te = document.querySelector('#tableEvents tbody');
                te.innerHTML = (data.byEvent || []).length
                    ? data.byEvent.map(e => {
                        const sel = crossFilters.event === e.event_type ? ' selected-row' : '';
                        return `<tr class="clickable-row${sel}" data-filter-event="${esc(e.event_type)}">
                            <td>${esc(EVENT_LABELS[e.event_type] || e.event_type)}</td>
                            <td><strong>${Number(e.total).toLocaleString('es-CL')}</strong></td>
                            <td>${Number(e.unique_visitors).toLocaleString('es-CL')}</td>
                        </tr>`;
                    }).join('')
                    : '<tr><td colspan="3" class="empty">Sin eventos para este filtro.</td></tr>';
                te.querySelectorAll('[data-filter-event]').forEach(tr => {
                    tr.addEventListener('click', () => toggleCrossFilter('event', tr.dataset.filterEvent));
                });

                // 10. Tabla Bots
                const tb = document.querySelector('#tableBots tbody');
                tb.innerHTML = (data.botActivity || []).length
                    ? data.botActivity.map(b => `<tr>
                        <td><strong>🤖 ${esc(b.bot_name)}</strong></td>
                        <td>${Number(b.hits).toLocaleString('es-CL')}</td>
                        <td>${Number(b.pages_crawled).toLocaleString('es-CL')}</td>
                        <td class="mono">${esc(b.last_seen)}</td>
                    </tr>`).join('')
                    : '<tr><td colspan="4" class="empty">Aún no han pasado bots SEO/IA en este período.</td></tr>';

                // 11. Últimas 60 visitas
                recentCache = data.recent || [];
                renderRecentTable(document.getElementById('liveSearch').value);
            } catch (err) {
                console.error('Error cargando analítica:', err);
            } finally {
                wrap.classList.remove('is-loading');
                setTimeout(notifyParentHeight, 120);
            }
        }

        document.querySelectorAll('#rangeButtons button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#rangeButtons button').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentRange = btn.dataset.range;
                crossFilters.date = '';
                renderActiveFilterChips();
                loadStats();
            });
        });

        document.getElementById('botFilter').addEventListener('change', (e) => {
            currentBots = e.target.value;
            renderActiveFilterChips();
            loadStats();
        });

        document.getElementById('kpiCardOrganic').addEventListener('click', () => {
            toggleCrossFilter('channel', 'Orgánico (Buscador)');
        });

        document.getElementById('kpiCardBots').addEventListener('click', () => {
            currentBots = currentBots === 'only' ? 'exclude' : 'only';
            document.getElementById('botFilter').value = currentBots;
            renderActiveFilterChips();
            loadStats();
        });

        document.getElementById('clearAllFiltersBtn').addEventListener('click', clearAllCrossFilters);
        document.getElementById('refreshBtn').addEventListener('click', loadStats);
        document.getElementById('liveSearch').addEventListener('input', (e) => renderRecentTable(e.target.value));

        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                navigator.clipboard.writeText(btn.dataset.copy || '');
                const orig = btn.textContent;
                btn.textContent = '¡Copiado!';
                setTimeout(() => { btn.textContent = orig; }, 1500);
            });
        });

        window.addEventListener('resize', () => scheduleHeightSync(80));
        window.addEventListener('orientationchange', () => scheduleHeightSync(180));
        window.addEventListener('load', () => scheduleHeightSync(100));
        window.addEventListener('message', (ev) => {
            if (ev.origin !== window.location.origin) return;
            if (ev.data && ev.data.type === 'caliperAnalyticsRequestHeight') {
                scheduleHeightSync(40);
            }
        });
        if (typeof ResizeObserver !== 'undefined') {
            const wrapObserverEl = document.getElementById('dashboardWrap');
            if (wrapObserverEl) {
                const ro = new ResizeObserver(() => scheduleHeightSync(50));
                ro.observe(wrapObserverEl);
            }
        }
        renderActiveFilterChips();
        loadStats();
    </script>
</body>
</html>
