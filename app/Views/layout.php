<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php
$path = trim(uri_string(), '/');
$descriptions = [
    ''              => 'Make your link-in-bio page at linkly.page/yourname. Add your social pages, videos and shop, then share one link.',
    'developers'    => 'Manage your linkly.page from a terminal, your own code or an AI assistant.',
    'terms'         => 'The rules for using linkly.page.',
    'signup'        => 'Claim your own linkly.page address and put all your links on one page.',
    'privacy'       => 'What linkly.page collects, why, and the choices you have.',
    'cookie-policy' => 'The two essential cookies linkly.page uses. No tracking or advertising cookies.',
    'data-policy'   => 'How linkly.page stores, protects and deletes your data.',
];
?>
<?= view('meta', [
    'pageTitle' => $path === '' ? 'Linkly: all your links in one place' : $title . ' | Linkly',
    'desc'      => $descriptions[$path] ?? $descriptions[''],
    'url'       => base_url($path),
    'index'     => isset($descriptions[$path]),
    'ld'        => ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Linkly', 'url' => 'https://linkly.page/',
],
]) ?>
<link rel="stylesheet" href="/assets/app.css?v=10">
<script src="/assets/app.js?v=10" defer></script>
</head>
<body>
<?php $signedIn = (bool) session('uid');
$nav = [['/#features', 'Features'], ['/#how', 'How it works'], ['/#faq', 'FAQ'], ['/developers', 'Developers']]; ?>
<header class="top"><div>
  <a class="brand" href="/"><img src="/favicon.svg" alt="" width="30" height="30">Linkly</a>
  <nav class="links" aria-label="Main"><?php foreach ($nav as [$href, $label]): ?><a href="<?= $href ?>"><?= $label ?></a><?php endforeach ?></nav>
  <div class="acts">
  <?php if ($signedIn): ?>
    <form method="post" action="/logout"><?= csrf_field() ?><button class="plain">Log out</button></form>
    <a class="btn small" href="/dashboard">Dashboard</a>
  <?php else: ?>
    <a class="login" href="/login">Log in</a>
    <a class="btn small" href="/signup">Get started</a>
  <?php endif ?>
    <details class="menu">
      <summary aria-label="Menu"><i></i><i></i><i></i></summary>
      <nav aria-label="Menu"><?php foreach ($nav as [$href, $label]): ?><a href="<?= $href ?>"><?= $label ?></a><?php endforeach ?><?php if (! $signedIn): ?><a href="/login">Log in</a><?php endif ?></nav>
    </details>
  </div>
</div></header>
<main class="<?= url_is('/') ? 'wide' : (url_is('dashboard') ? 'dashmain' : (url_is('developers') ? 'docs' : '')) ?>"><?= $this->renderSection('main') ?></main>
<footer class="foot">
  <div class="cols">
    <div class="about"><a class="brand" href="/"><img src="/favicon.svg" alt="" width="30" height="30">Linkly</a><p>All your links in one place.</p></div>
    <nav aria-label="Product"><h4>Product</h4><a href="/#features">Features</a><a href="/#how">How it works</a><a href="/#faq">FAQ</a><a href="/signup">Create your page</a><a href="/login">Log in</a></nav>
    <nav aria-label="Developers"><h4>Developers</h4><a href="/developers">API guide</a><a href="/developers#cli">Command line</a><a href="/developers#ai">AI assistants</a><a href="/openapi.json">OpenAPI</a></nav>

    <nav aria-label="Legal"><h4>Legal</h4><a href="/terms">Terms</a><a href="/privacy">Privacy</a><a href="/cookie-policy">Cookies</a><a href="/data-policy">Data policy</a></nav>
  </div>
  <div class="base"><span>&copy; <?= date('Y') ?></span><span><a href="https://github.com/mehranshahmiri/linkly">Free and open source</a></span></div>
</footer>
</body>
</html>
