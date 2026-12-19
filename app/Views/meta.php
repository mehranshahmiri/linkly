<?php
/** @var string $pageTitle @var string $desc @var string $url @var bool $index */
?>
<title><?= esc($pageTitle) ?></title>
<meta name="description" content="<?= esc($desc, 'attr') ?>">
<?php if ($index): ?><link rel="canonical" href="<?= esc($url) ?>"><?php else: ?><meta name="robots" content="noindex"><?php endif ?>
<meta property="og:site_name" content="Linkly">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= esc($pageTitle, 'attr') ?>">
<meta property="og:description" content="<?= esc($desc, 'attr') ?>">
<meta property="og:url" content="<?= esc($url) ?>">
<meta property="og:image" content="<?= base_url('og.png') ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0a0a0a">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<script type="application/ld+json"><?= json_encode($ld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) ?></script>
