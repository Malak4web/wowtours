<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/llms-full.txt', [PageController::class, 'llmsFull']);

// === Legacy wow-tour.de WordPress URLs -> 301 Permanent Redirects (Preserves 100% SEO Equity) ===
$legacyRedirects = [
    'kairo-1-tagesausflug' => '/ausfluege/privater-ausflug-kairo',
    'kairo-flug' => '/ausfluege/tagesausflug-kairo-flugzeug',
    'kairo-2-tagesausflug' => '/ausfluege/kairo-2-tage-privat',
    'privater-ausflug-von-hurghada-nach-kairo-2-tage-mit-flugzeug' => '/ausfluege/kairo-2-tage-mit-flugzeug',
    '2-tagestour-kairo-alexandria' => '/ausfluege/2-tagestour-kairo-alexandria',
    'pyramiden-ausflug-nach-sakkara-dahschur-und-gizeh' => '/ausfluege/pyramiden-sakkara-dahschur-gizeh',
    'kairo-tagesatour-a-la-carte' => '/ausfluege/kairo-a-la-carte',
    '3-tagestour-kairo-safari-fayoum' => '/ausfluege/kairo-safari-fayoum-3-tage',
    'luxor-1-tagesausflug' => '/ausfluege/privater-ausflug-luxor',
    'privater-tagesausflug-nach-luxor' => '/ausfluege/privater-ausflug-luxor',
    'luxor-2-tagesausflug' => '/ausfluege/luxor-2-tage-privat',
    'luxor-tagesausflug-mit-heissluftballonfahrt' => '/ausfluege/luxor-mit-heissluftballon',
    'dendera-abydos-privat' => '/ausfluege/dendera-abydos-privat',
    'dendera-halber-tag' => '/ausfluege/dendera-halber-tag',
    '3-tage-ausflug-nach-abydos-dendera-luxor' => '/ausfluege/3-tage-luxor-dendera-abydos',
    'assuan-1-tagesausflug' => '/ausfluege/assuan-1-tag-und-2-tage-abu-simbel',
    'assuan-abu-simbel' => '/ausfluege/assuan-1-tag-und-2-tage-abu-simbel',
    'assuan-abusimbel-und-luxor-3-tages-tour' => '/ausfluege/assuan-abu-simbel-luxor-3-tage',
    'koptische-kloester' => '/ausfluege/koptische-kloester',
    'paradise-insel-schnorchel-tour' => '/ausfluege/paradise-insel-schnorchel-tour',
    'utopia-insel-schnorcheln' => '/ausfluege/utopia-insel-schnorcheln',
    'delfin-ausflug-hurghada-vip-elite-ausflug' => '/ausfluege/delfin-ausflug-vip-elite',
    'schnorcheln-abu-dabab' => '/ausfluege/schnorcheln-abu-dabab',
    'schnorchelausflug-nach-sharm-el-naga' => '/ausfluege/sharm-el-naga-schnorcheln',
    'glasbodenboot' => '/ausfluege/glasbodenboot-hurghada',
    'schnorchelausflug-hurghada' => '/ausfluege/schnorchelausflug-hurghada-ganztag',
    'el-gouna-bbq' => '/ausfluege/el-gouna-bbq-bootstour',
    'quad-tour' => '/ausfluege/quad-tour-vormittag-nachmittag',
    'jeep-tour' => '/ausfluege/private-jeep-safari-reiten',
    'jeep-safari-quad' => '/ausfluege/private-jeep-safari-reiten',
    'reiten' => '/ausfluege/reiten-wueste-und-meer',
    'hurghada' => '/ausfluege/hurghada-stadtrundfahrt-privat',
    'private-tour-el-gouna' => '/ausfluege/el-gouna-stadtrundfahrt-privat',
    '3-tage-reise-nach-kairo-bahariya-oase-und-weisse-wueste' => '/ausfluege/3-tage-kairo-weisse-wueste',
    '5-taegige-rundreise-luxor-oasen-wuesten-kairo' => '/ausfluege/5-tage-luxor-oasen-weisse-wueste-kairo',
    'suedaegypten-rundreise-7-tage-luxor-assuan-abu-simbel' => '/ausfluege/7-tage-suedaegypten-rundreise',
    'rundreise-7-tage-nordaegypten-kairo-alexandria-und-fayoum-oase' => '/ausfluege/rundreise-7-tage-nordaegypten',
    'aegypten-rundreise-7-tage-kairo-alexandria-fayoum-oase-und-safari-fayoum' => '/ausfluege/rundreise-7-tage-nordaegypten',
    '7-tagige-rundreise-assuan-abu-simbel-luxor-oasen-wusten-kairo' => '/ausfluege/7-tage-assuan-oasen-kairo',
    '11-tage-rundreise-aegypten' => '/ausfluege/11-tage-rundreise-aegypten',
    'ausfluege-ab-hurghada' => '/regionen/hurghada',
    'ausfluege-ab-el-gouna' => '/regionen/el-gouna',
    'ausfluege-ab-sahl-hasheesh' => '/regionen/sahl-hasheesh',
    'ausfluege-ab-makadi-bay' => '/regionen/makadi-bay',
    'ausfluege-ab-soma-bay' => '/regionen/soma-bay',
    'ausfluege-ab-safaga-hafen' => '/regionen/safaga-hafen',
    'ausfluege-ab-el-quseir' => '/regionen/el-quseir',
    'ausfluege-ab-marsa-alam' => '/regionen/marsa-alam',
    'ausfluege-ab-kairo' => '/regionen/kairo',
    'flughafentransfer-von-hurghada-nach-hurghada' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-el-gouna' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-sahl-hasheesh' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-makadi-bay' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-soma-bay' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-safaga' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-el-quseir' => '/flughafentransfer',
    'flughafentransfer-von-hurghada-nach-marsa-alam' => '/flughafentransfer',
    'flughafentransfer-buchen' => '/flughafentransfer',
    'anfrage-an-wow-flughafentransfer' => '/flughafentransfer',
    'aegypten-visum-am-flughafen' => '/tipps/aegypten-visum-am-flughafen',
    'hurghada-tipps' => '/tipps/hurghada-tipps',
    'senzo-mall' => '/tipps/senzo-mall',
    'aegypten-ausfluege' => '/ausfluege',
    'ausfluege-hurghada' => '/ausfluege',
    'ausfluege-in-aegypten' => '/ausfluege',
    'aegypten-rundreisen' => '/ausfluege?cat=multiday',
    'kultur-ausfluege' => '/ausfluege?cat=cairo',
    'safari-ausfluege' => '/ausfluege?cat=desert',
    'schnorchel-touren' => '/ausfluege?cat=sea',
    'ausfluege-online-buchen' => '/kontakt',
    'anfrage-an-wow-ausfluege' => '/kontakt',
    'wow-tour' => '/',
    'home' => '/',
    'hurghada-tipps/aegypten-ausfluege' => '/ausfluege',
    'flug-hotel' => '/kontakt',
    'angebote' => '/ausfluege',

    // Legacy WordPress / Rank Math Sitemaps
    'sitemap_index.xml' => '/sitemap.xml',
    'page-sitemap.xml' => '/sitemap.xml',
    'wp-sitemap.xml' => '/sitemap.xml',

    // Legacy English / old-site top-level routes
    'about' => '/ueber-uns',
    'about-us' => '/ueber-uns',
    'contact' => '/kontakt',
    'contact-us' => '/kontakt',
    'excursions' => '/ausfluege',
    'packages' => '/ausfluege?cat=multiday',
    'category' => '/ausfluege',
    'transfers' => '/flughafentransfer',
    'airport-transfer' => '/flughafentransfer',
    'reviews' => '/gaestebuch',
    'testimonials' => '/gaestebuch',
    'privacy-policy' => '/datenschutz',
    'imprint' => '/impressum',
];

foreach ($legacyRedirects as $oldSlug => $newTarget) {
    Route::permanentRedirect('/'.$oldSlug, $newTarget);
}

// Legacy wildcard prefixes (/excursions/*, /packages/*, /category/*) -> 301 Permanent Redirects
Route::get('/excursions/{slug?}', function (?string $slug = null) {
    return redirect('/ausfluege', 301);
})->where('slug', '.*');

Route::get('/packages/{slug?}', function (?string $slug = null) {
    return redirect('/ausfluege?cat=multiday', 301);
})->where('slug', '.*');

Route::get('/category/{slug?}', function (?string $slug = null) {
    $map = [
        'cairo' => '/ausfluege?cat=cairo',
        'kairo' => '/ausfluege?cat=cairo',
        'luxor' => '/ausfluege?cat=luxor',
        'sea' => '/ausfluege?cat=sea',
        'snorkeling' => '/ausfluege?cat=sea',
        'schnorcheln' => '/ausfluege?cat=sea',
        'desert' => '/ausfluege?cat=desert',
        'safari' => '/ausfluege?cat=desert',
        'multiday' => '/ausfluege?cat=multiday',
        'roundtrips' => '/ausfluege?cat=multiday',
    ];
    $key = strtolower(trim((string) $slug, '/'));

    return redirect($map[$key] ?? '/ausfluege', 301);
})->where('slug', '.*');

Route::get('/{any?}', [PageController::class, 'show'])
    ->where('any', '^(?!api).*$');
