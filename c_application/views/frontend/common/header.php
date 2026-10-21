<?php
$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = parse_url(base_url(), PHP_URL_PATH) ?: '/';
if(strpos($rawPath, $basePath) === 0){
    $rawPath = substr($rawPath, strlen($basePath));
}
$rawPath = trim($rawPath, '/');

$langCodes   = array();
$defaultCode = '';
foreach($language as $l){
    $langCodes[] = $l['code'];
    if($l['default'] == 1) $defaultCode = $l['code'];
}
if($defaultCode === '' && !empty($langCodes)) $defaultCode = $langCodes[0];

$pathSegments = $rawPath === '' ? array() : explode('/', $rawPath);
if(!empty($pathSegments) && in_array(strtolower($pathSegments[0]), $langCodes)){
    array_shift($pathSegments);
}
$cleanPath = implode('/', $pathSegments);

$buildLangUrl = function($code, $cleanPath, $defaultCode){
    $parts = array();
    if($code !== $defaultCode) $parts[] = $code;
    if($cleanPath !== '')      $parts[] = $cleanPath;
    return base_url(implode('/', $parts));
};

$canonicalUrl = $buildLangUrl($clanguage['code'], $cleanPath, $defaultCode);

$localeMap = array(
    'en' => 'en_US',
    'az' => 'az_AZ',
    'ru' => 'ru_RU',
);
$buildLocale = function($code) use ($localeMap){
    $c = strtolower($code);
    return isset($localeMap[$c]) ? $localeMap[$c] : $c.'_'.strtoupper($c);
};
$currentLocale = $buildLocale($clanguage['code']);

$logoUrl = !empty($setting['logo']) ? base_url('uploads/'.$setting['logo']) : '';

// Resolve og:image to an absolute URL. $page['meta_image'] from DB may be only a filename.
$ogImageSrc = !empty($page['meta_image']) ? $page['meta_image'] : '';
if($ogImageSrc && !preg_match('#^https?://#i', $ogImageSrc)){
    $ogImageSrc = base_url('uploads/'.ltrim($ogImageSrc, '/'));
}
$ogImage       = $ogImageSrc ?: $logoUrl;
$ogImageIsCard = !empty($ogImageSrc);
$ogImageAlt    = htmlspecialchars($setting['logo_alt'] ?? $setting['name']);

// Per-language path override (for modules/single where slug differs per language)
$hreflangPaths = isset($hreflangPaths) && is_array($hreflangPaths) ? $hreflangPaths : array();

// Cache-busting file-mtime helper
if(!function_exists('setapp_asset_mtime')){
    function setapp_asset_mtime($relPath){
        $full = FCPATH.ltrim($relPath, '/');
        if(is_file($full)) return '?v='.filemtime($full);
        return '';
    }
}

// E.164 phone normalization for JSON-LD
$phoneE164 = isset($setting['phone']) ? preg_replace('/[^\d+]/', '', $setting['phone']) : '';
if($phoneE164 !== '' && $phoneE164[0] !== '+') $phoneE164 = '+'.$phoneE164;

$isNoindex = !empty($noindex);
?><!doctype html>
<html lang="<?= $clanguage['code'] ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#601853">
    <meta name="author" content="Ilgar Guliyev">
    <meta name="robots" content="<?= $isNoindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' ?>">
    <?php if(!$isNoindex && !empty($page['meta_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($page['meta_keywords']) ?>">
    <?php endif; ?>
    <meta name="google-site-verification" content="ru6L2nTr_lHwU3CZYTh2bz-xj8MfVtRa2qbDg5s9t3Y">
    <title><?= htmlspecialchars($title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page['meta_description'] ?? '') ?>">
    <?php if(!$isNoindex): ?>
    <link rel="canonical" href="<?= $canonicalUrl ?>">
    <?php foreach($language as $value):
            $pathForLang = isset($hreflangPaths[$value['code']]) ? $hreflangPaths[$value['code']] : $cleanPath;
            $hreflangUrl = $buildLangUrl($value['code'], $pathForLang, $defaultCode);
    ?>
        <link rel="alternate" hreflang="<?= $value['code'] ?>" href="<?= $hreflangUrl ?>">
        <?php if($value['code'] === $defaultCode): ?>
            <link rel="alternate" hreflang="x-default" href="<?= $hreflangUrl ?>">
        <?php endif; ?>
    <?php endforeach; ?>
    <?php endif; ?>

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= htmlspecialchars($setting['name']) ?>" />
    <meta property="og:url" content="<?= $canonicalUrl ?>" />
    <meta property="og:title" content="<?= htmlspecialchars($title) ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($page['meta_description'] ?? '') ?>" />
    <meta property="og:locale" content="<?= $currentLocale ?>" />
    <?php foreach($language as $value): if($value['code'] === $clanguage['code']) continue; ?>
        <meta property="og:locale:alternate" content="<?= $buildLocale($value['code']) ?>" />
    <?php endforeach; ?>
    <?php if($ogImage): ?>
        <meta property="og:image" content="<?= $ogImage ?>" />
        <meta property="og:image:alt" content="<?= $ogImageAlt ?>" />
        <?php if($ogImageIsCard): ?>
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        <?php endif; ?>
    <?php endif; ?>

    <meta name="twitter:card" content="<?= $ogImageIsCard ? 'summary_large_image' : 'summary' ?>" />
    <meta name="twitter:title" content="<?= htmlspecialchars($title) ?>" />
    <meta name="twitter:description" content="<?= htmlspecialchars($page['meta_description'] ?? '') ?>" />
    <?php if($ogImage): ?>
        <meta name="twitter:image" content="<?= $ogImage ?>" />
        <meta name="twitter:image:alt" content="<?= $ogImageAlt ?>" />
    <?php endif; ?>

    <link rel="icon" href="<?= base_url('public') ?>/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="<?= base_url('public') ?>/apple-touch-icon.png">
    <link rel="manifest" href="<?= base_url('public') ?>/site.webmanifest">
    <?php if(!empty($setting['white_logo'])):
        $wl = 'uploads/'.$setting['white_logo'];
    ?>
        <link rel="preload" as="image" href="<?= base_url($wl) ?><?= setapp_asset_mtime($wl) ?>" fetchpriority="high">
    <?php endif; ?>
    <?php
        $isHome = isset($page) && empty($cleanPath);
        if($isHome && !empty($setting['hero_image'])):
            $hi = 'uploads/'.$setting['hero_image'];
    ?>
        <link rel="preload" as="image" href="<?= base_url($hi) ?><?= setapp_asset_mtime($hi) ?>" fetchpriority="high">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <?php $fontsUrl = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap'; ?>
    <link rel="preload" as="style" href="<?= $fontsUrl ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= $fontsUrl ?>"></noscript>

    <?php $faUrl = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css'; ?>
    <link rel="stylesheet" href="<?= $faUrl ?>" media="print" onload="this.media='all';this.onload=null" crossorigin="anonymous" referrerpolicy="no-referrer">
    <noscript><link rel="stylesheet" href="<?= $faUrl ?>" crossorigin="anonymous"></noscript>

    <link rel="stylesheet" type="text/css" href="<?= base_url('public/frontend/css/style.css'.config_item('cache')) ?>">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "@id": <?= json_encode(base_url().'#organization') ?>,
        "name": <?= json_encode($setting['name']) ?>,
        "url": <?= json_encode(base_url()) ?>,
        "logo": <?= json_encode($logoUrl) ?>,
        "description": <?= json_encode($setting['description']) ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": <?= json_encode($setting['address']) ?>,
            "addressLocality": "Baku",
            "addressCountry": "AZ"
        },
        "contactPoint": [{
            "@type": "ContactPoint",
            "contactType": "sales",
            "email": <?= json_encode($setting['email']) ?>,
            "telephone": <?= json_encode($phoneE164) ?>,
            "availableLanguage": <?= json_encode(array_map(function($l){ return $l['code']; }, $language)) ?>
        }],
        "sameAs": [
            <?php
            $social = array();
            if(!empty($setting['instagram'])) $social[] = json_encode($setting['instagram']);
            if(!empty($setting['whatsapp']))  $social[] = json_encode('https://wa.me/'.preg_replace('/\D/','',$setting['whatsapp']));
            echo implode(', ', $social);
            ?>
        ]
    }
    </script>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "@id": <?= json_encode(base_url().'#website') ?>,
        "name": <?= json_encode(label('schema_product_name'), JSON_UNESCAPED_UNICODE) ?>,
        "alternateName": <?= json_encode($setting['name'], JSON_UNESCAPED_UNICODE) ?>,
        "url": <?= json_encode(base_url()) ?>,
        "inLanguage": <?= json_encode($clanguage['code']) ?>,
        "publisher": { "@id": <?= json_encode(base_url().'#organization') ?> },
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": <?= json_encode(base_url().'modules?q={search_term_string}') ?>
            },
            "query-input": "required name=search_term_string"
        }
    }
    </script>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "@id": <?= json_encode(base_url().'#software') ?>,
        "name": <?= json_encode(label('schema_product_name'), JSON_UNESCAPED_UNICODE) ?>,
        "applicationCategory": "BusinessApplication",
        "applicationSubCategory": "Hotel Management System",
        "operatingSystem": "Web",
        "url": <?= json_encode(base_url()) ?>,
        "inLanguage": <?= json_encode($clanguage['code']) ?>,
        "publisher": { "@id": <?= json_encode(base_url().'#organization') ?> },
        "offers": {
            "@type": "Offer",
            "availability": "https://schema.org/InStock",
            "priceCurrency": "AZN",
            "url": <?= json_encode($buildLangUrl($clanguage['code'], 'contact', $defaultCode)) ?>
        }
    }
    </script>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-1MC76HHYT1"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-1MC76HHYT1');
	</script>
</head>
<body>
    <div class="page-bg" aria-hidden="true"></div>

    <header class="site-header" id="siteHeader">
        <div class="container nav-container">
            <a href="<?= flink() ?>" class="logo">
                <?php if(!empty($setting['white_logo'])): ?>
                    <img class="header-logo-img" src="<?= base_url('uploads/'.$setting['white_logo']) ?>" alt="<?= htmlspecialchars($setting['white_logo_alt'] ?? $setting['name']) ?>" fetchpriority="high" decoding="async" width="180" height="40">
                <?php else: ?>
                    <span class="logo-mark"><?= mb_strtoupper(mb_substr($setting['name'] ?: 'S', 0, 1)) ?></span>
                    <span class="logo-text"><?= htmlspecialchars($setting['name']) ?></span>
                <?php endif; ?>
            </a>

            <nav class="nav-main" id="navMain">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="<?= flink('modules') ?>" class="nav-link"><?= label('nav_modules') ?></a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= flink('solutions') ?>" class="nav-link"><?= label('nav_solutions') ?></a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= flink('about') ?>" class="nav-link"><?= label('nav_about') ?></a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= flink('faq') ?>" class="nav-link"><?= label('nav_faq') ?></a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= flink('contact') ?>" class="nav-link"><?= label('nav_contact') ?></a>
                    </li>
                </ul>
            </nav>

            <div class="nav-cta">
                <a href="<?= flink('contact') ?>" class="btn-primary"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>

                <?php if(!empty($language) && count($language) > 1): ?>
                <div class="lang-switch" id="langSwitch">
                    <button type="button" class="lang-current" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-globe"></i>
                        <span><?= strtoupper($clanguage['code']) ?></span>
                        <i class="fas fa-chevron-down lang-caret"></i>
                    </button>
                    <ul class="lang-menu">
                        <?php foreach($language as $lng): ?>
                            <li>
                                <a href="<?= langUrl($lng['code']) ?>" class="<?= $lng['code'] === $clanguage['code'] ? 'is-active' : '' ?>">
                                    <span class="lang-code"><?= strtoupper($lng['code']) ?></span>
                                    <span class="lang-name"><?= label(htmlspecialchars($lng['name'])) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <button class="nav-burger" id="navBurger" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <main id="main">