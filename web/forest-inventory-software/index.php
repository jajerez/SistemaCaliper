<?php
require_once dirname(__DIR__) . '/seo/landing_template.php';

renderCalyperSeoLanding([
    'lang'              => 'en',
    'og_locale'         => 'en_US',
    'canonical'         => 'https://ahusa.cl/forest-inventory-software/',
    'title'             => 'Forest Inventory Processing Software Online | Calyper by OpenFields',
    'description'       => 'Validate and process forest inventory plots for timber plantations and multi-species native forests. Automated DBH-Height models, Site Index, volume equations, and PDF/Excel reports.',
    'keywords'          => 'forest inventory software, forestry biometry tool, DBH height regression models, site index calculator, timber volume calculation, stem taper equations, forestry plot validation, OpenFields Calyper',
    'offer_desc'        => 'Free guest access with real sample datasets plus Professional and Enterprise editions.',
    'badge'             => 'OpenFields SpA · Over 2,000,000 ha processed',
    'h1'                => 'Cloud Forest Inventory Software for Plantations & Multi-Species Forests',
    'lead'              => 'Calyper automatically audits field plot Excel spreadsheets, fits DBH-Height regressions by stand, evaluates Site Index curves, and delivers audit-ready volume tables and PDF charts.',
    'cta_primary'       => 'Launch Calyper Free',
    'cta_secondary'     => 'Download Real Sample Reports (.zip)',
    'cta_register'      => 'Create Free Account',
    'stats'             => [
        ['num' => '2M+ ha', 'lbl' => 'Hectares processed'],
        ['num' => '9 Models', 'lbl' => 'DBH-Height regressions'],
        ['num' => '100% Web', 'lbl' => 'Excel + PDF Reports'],
    ],
    'features_title'    => 'End-to-end forestry biometry built for speed and field accuracy',
    'features_subtitle' => 'Engineered for forestry consultants, timberland managers, carbon project developers, and researchers worldwide.',
    'features'          => [
        [
            'title' => 'Automated Field Plot Data Validation',
            'desc'  => 'Instantly flags DBH, total height, pruning height, slenderness ratio, blank rows, and stem-quality anomalies before computing stand volume.',
        ],
        [
            'title' => 'DBH-Height Modeling & Site Index Curves',
            'desc'  => 'Select from 9 height-diameter regression equations per stand and test custom Site Index functions tailored to any species and region.',
        ],
        [
            'title' => 'Multi-Species & Custom Volume Equations',
            'desc'  => 'Process commercial plantations (pine, eucalyptus, coppice) or complex multi-species native forests using your own country volume models.',
        ],
        [
            'title' => 'Audit-Ready Excel & PDF Chart Packages',
            'desc'  => 'Every run outputs a clean ZIP archive containing plot statistics, model coefficients, volume checks, and publication-ready regression PDFs.',
        ],
        [
            'title' => 'Macro-Free Templates & Real Demo Plots',
            'desc'  => 'Download clean, macro-free Excel templates and real pine, eucalyptus, and native forest datasets to benchmark Calyper in minutes.',
        ],
        [
            'title' => 'Zero-Install Cloud Python Engine',
            'desc'  => 'Run heavy forest inventories from any browser without desktop licenses, with persistent history for registered forestry teams.',
        ],
    ],
    'faq_title'         => 'Frequently Asked Questions',
    'faqs'              => [
        [
            'q' => 'Can I use Calyper outside Chile with my own regional volume equations?',
            'a' => 'Yes. You can define custom species and volume functions in the Modelos-Volumen.xlsx workbook for any forest region worldwide (North America, Europe, Latin America, Oceania).',
        ],
        [
            'q' => 'Does Calyper handle both commercial plantations and native mixed forests?',
            'a' => 'Yes. Calyper processes single-species plantations (including coppice) and multi-species natural forests in the same workflow.',
        ],
        [
            'q' => 'Do I need to install desktop software or enable Excel macros?',
            'a' => 'No. Everything runs securely in the browser and all input/output Excel files are 100% macro-free.',
        ],
    ],
    'cta_band_title'    => 'Validate and process your forest inventory plots in minutes',
    'cta_band_desc'     => 'Try the live guest workspace with real datasets or create a free account to keep your project history organized.',
]);
