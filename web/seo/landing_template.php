<?php
/**
 * Plantilla reutilizable para las landing pages SEO internacionales (ES / EN / PT)
 * de Sistema Calyper — OpenFields SpA (https://ahusa.cl).
 */
require_once __DIR__ . '/seo_helpers.php';
require_once dirname(__DIR__) . '/auth/security.php';
require_once dirname(__DIR__) . '/analytics/schema.php';

function renderCalyperSeoLanding(array $cfg): void
{
    registrarBotSiAplica((string) ($_SERVER['REQUEST_URI'] ?? '/'), (string) ($cfg['lang'] ?? 'es'));
    $lang        = htmlspecialchars($cfg['lang'], ENT_QUOTES, 'UTF-8');
    $ogLocale    = htmlspecialchars($cfg['og_locale'], ENT_QUOTES, 'UTF-8');
    $title       = htmlspecialchars($cfg['title'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($cfg['description'], ENT_QUOTES, 'UTF-8');
    $keywords    = htmlspecialchars($cfg['keywords'], ENT_QUOTES, 'UTF-8');
    $canonical   = htmlspecialchars($cfg['canonical'], ENT_QUOTES, 'UTF-8');
    $ogImage     = 'https://ahusa.cl/imagenes/Bosque%20con%20logo%20Openfields.PNG';

    $schemaSoftware = [
        '@context'            => 'https://schema.org',
        '@type'               => 'SoftwareApplication',
        'name'                => 'Sistema Calyper — OpenFields',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem'     => 'Web Browser',
        'inLanguage'          => ['es', 'en', 'pt'],
        'url'                 => $cfg['canonical'],
        'image'               => $ogImage,
        'description'         => $cfg['description'],
        'offers'              => [
            '@type'         => 'Offer',
            'price'         => '0',
            'priceCurrency' => 'USD',
            'description'   => $cfg['offer_desc'],
        ],
        'publisher'           => [
            '@type'  => 'Organization',
            'name'   => 'OpenFields SpA',
            'url'    => 'https://ahusa.cl/',
            'email'  => 'contacto@ahusa.cl',
            'sameAs' => ['https://www.linkedin.com/company/openfields'],
        ],
    ];

    $schemaFaq = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(static function ($item) {
            return [
                '@type'          => 'Question',
                'name'           => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $item['a'],
                ],
            ];
        }, $cfg['faqs']),
    ];

    $appUrl = '/?utm_source=seo&utm_medium=landing&utm_campaign=' . urlencode($cfg['lang']);
    $registerUrl = '/auth/register.php?utm_source=seo&utm_medium=landing&utm_campaign=' . urlencode($cfg['lang']);
    ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#0f3d24">
    <link rel="canonical" href="<?php echo $canonical; ?>">
    <link rel="icon" href="/iconos/Caliper_valida.ico" type="image/x-icon">

    <!-- Hreflang internacional (ES / EN / PT) -->
    <link rel="alternate" hreflang="es" href="https://ahusa.cl/software-inventario-forestal/">
    <link rel="alternate" hreflang="en" href="https://ahusa.cl/forest-inventory-software/">
    <link rel="alternate" hreflang="pt" href="https://ahusa.cl/software-inventario-florestal/">
    <link rel="alternate" hreflang="x-default" href="https://ahusa.cl/forest-inventory-software/">

    <!-- Open Graph / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Sistema Calyper · OpenFields SpA">
    <meta property="og:locale" content="<?php echo $ogLocale; ?>">
    <meta property="og:title" content="<?php echo $title; ?>">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:url" content="<?php echo $canonical; ?>">
    <meta property="og:image" content="<?php echo $ogImage; ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $description; ?>">
    <meta name="twitter:image" content="<?php echo $ogImage; ?>">

<?php echo caliperRenderAnalyticsHeadTags(); ?>
    <script type="application/ld+json"><?php echo json_encode($schemaSoftware, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
    <script type="application/ld+json"><?php echo json_encode($schemaFaq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6faf7;
            --surface: #ffffff;
            --forest: #0f3d24;
            --forest-2: #165b36;
            --accent: #1d7a46;
            --accent-soft: #e6f4ec;
            --ink: #13221a;
            --muted: #4b6155;
            --border: #d8e5dd;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .nav-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 68px;
            flex-wrap: wrap;
            padding: 10px 0;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            color: var(--forest);
            font-size: 1.05rem;
        }
        .brand img { height: 38px; width: auto; }
        .nav-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .lang-switch {
            display: inline-flex;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 3px;
            gap: 2px;
        }
        .lang-switch a {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--muted);
        }
        .lang-switch a.active {
            background: var(--forest);
            color: #fff;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.92rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 8px 20px rgba(29, 122, 70, 0.22);
        }
        .btn-outline {
            background: var(--surface);
            color: var(--forest);
            border-color: var(--border);
        }
        .hero {
            background: linear-gradient(135deg, #0b2e1b 0%, #144d2e 55%, #1d6b40 100%);
            color: #fff;
            padding: 64px 0 56px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 36px;
            align-items: center;
        }
        .pill {
            display: inline-block;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #d9f9e6;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .hero h1 {
            font-size: clamp(1.9rem, 3.6vw, 2.85rem);
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 18px;
            letter-spacing: -0.02em;
        }
        .hero p.lead {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 26px;
        }
        .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .hero-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            padding: 18px;
            backdrop-filter: blur(6px);
        }
        .hero-card img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            display: block;
            margin-bottom: 14px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            text-align: center;
        }
        .stat-box {
            background: rgba(0, 0, 0, 0.22);
            border-radius: 12px;
            padding: 10px 8px;
        }
        .stat-num { font-size: 1.15rem; font-weight: 800; color: #a7f3c8; }
        .stat-lbl { font-size: 0.72rem; color: rgba(255, 255, 255, 0.82); }
        section { padding: 56px 0; }
        .section-head { text-align: center; max-width: 720px; margin: 0 auto 36px; }
        .section-head h2 {
            font-size: clamp(1.5rem, 2.5vw, 2.05rem);
            color: var(--forest);
            font-weight: 800;
            margin-bottom: 10px;
        }
        .section-head p { color: var(--muted); font-size: 0.98rem; }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 61, 36, 0.04);
        }
        .card h3 {
            font-size: 1.05rem;
            color: var(--forest);
            margin-bottom: 8px;
            font-weight: 700;
        }
        .card p { font-size: 0.92rem; color: var(--muted); }
        .badge-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--accent-soft);
            color: var(--accent);
            font-weight: 800;
            margin-bottom: 12px;
        }
        .faq-list { max-width: 820px; margin: 0 auto; display: grid; gap: 14px; }
        .faq-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 22px;
        }
        .faq-item h3 { font-size: 1rem; color: var(--forest); margin-bottom: 6px; }
        .faq-item p { font-size: 0.92rem; color: var(--muted); }
        .cta-band {
            background: var(--forest);
            color: #fff;
            border-radius: 20px;
            padding: 40px 28px;
            text-align: center;
            max-width: 960px;
            margin: 0 auto;
        }
        .cta-band h2 { font-size: 1.65rem; margin-bottom: 10px; }
        .cta-band p { color: rgba(255, 255, 255, 0.88); max-width: 660px; margin: 0 auto 24px; }
        footer {
            border-top: 1px solid var(--border);
            background: var(--surface);
            padding: 28px 0;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        @media (max-width: 880px) {
            .hero-grid, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body data-caliper-lang="<?php echo $lang; ?>">
    <header>
        <div class="container nav-bar">
            <a href="<?php echo htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8'); ?>" class="brand">
                <img src="/imagenes/LogoOpenfields.png" alt="OpenFields SpA — Sistema Calyper">
                <span>Sistema Calyper · OpenFields</span>
            </a>
            <div class="nav-right">
                <nav class="lang-switch" aria-label="Language selector">
                    <a href="/software-inventario-forestal/" class="<?php echo $cfg['lang'] === 'es' ? 'active' : ''; ?>">ES</a>
                    <a href="/forest-inventory-software/" class="<?php echo $cfg['lang'] === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="/software-inventario-florestal/" class="<?php echo $cfg['lang'] === 'pt' ? 'active' : ''; ?>">PT</a>
                </nav>
                <a href="<?php echo htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary" data-track-event="cta_enter_app">
                    <?php echo htmlspecialchars($cfg['cta_primary'], ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="pill"><?php echo htmlspecialchars($cfg['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <h1><?php echo htmlspecialchars($cfg['h1'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="lead"><?php echo htmlspecialchars($cfg['lead'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="hero-actions">
                        <a href="<?php echo htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary" data-track-event="cta_enter_app">
                            <?php echo htmlspecialchars($cfg['cta_primary'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <a href="/archivos_bajar/Calyper%20Ejemplo%20de%20Reportes%20Reales.zip" download class="btn btn-outline" data-track-event="download_examples">
                            <?php echo htmlspecialchars($cfg['cta_secondary'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                </div>
                <div class="hero-card">
                    <img src="/imagenes/Bosque%20con%20logo%20Openfields.PNG" alt="<?php echo $title; ?>">
                    <div class="stats">
                        <?php foreach ($cfg['stats'] as $st) : ?>
                        <div class="stat-box">
                            <div class="stat-num"><?php echo htmlspecialchars($st['num'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="stat-lbl"><?php echo htmlspecialchars($st['lbl'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="section-head">
                    <h2><?php echo htmlspecialchars($cfg['features_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?php echo htmlspecialchars($cfg['features_subtitle'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class="grid-3">
                    <?php foreach ($cfg['features'] as $idx => $feat) : ?>
                    <article class="card">
                        <div class="badge-num"><?php echo $idx + 1; ?></div>
                        <h3><?php echo htmlspecialchars($feat['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($feat['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section style="background: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
            <div class="container">
                <div class="section-head">
                    <h2><?php echo htmlspecialchars($cfg['faq_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                </div>
                <div class="faq-list">
                    <?php foreach ($cfg['faqs'] as $faq) : ?>
                    <article class="faq-item">
                        <h3><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="cta-band">
                    <h2><?php echo htmlspecialchars($cfg['cta_band_title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?php echo htmlspecialchars($cfg['cta_band_desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="hero-actions" style="justify-content:center;">
                        <a href="<?php echo htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary" data-track-event="cta_enter_app">
                            <?php echo htmlspecialchars($cfg['cta_primary'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <a href="<?php echo htmlspecialchars($registerUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline" data-track-event="register_click">
                            <?php echo htmlspecialchars($cfg['cta_register'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-row">
            <div>&copy; <?php echo date('Y'); ?> OpenFields SpA · Sistema Calyper (ahusa.cl) · Santiago, Chile</div>
            <div style="display:flex; gap:16px; flex-wrap:wrap;">
                <a href="mailto:contacto@ahusa.cl">contacto@ahusa.cl</a>
                <a href="https://www.linkedin.com/company/openfields" target="_blank" rel="noopener">LinkedIn OpenFields</a>
                <a href="/llms.txt">llms.txt</a>
            </div>
        </div>
    </footer>

    <script src="/analytics/traffic_tracker.js?v=1" defer></script>
</body>
</html>
    <?php
}
