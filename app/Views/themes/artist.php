<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<?php
helper('platform');
$name  = $user['name'] ?: $user['handle'];
$url   = base_url($user['handle']);
$words = explode(' ', $name, 2);
$photo = $user['photo'] !== '' ? '/uploads/' . $user['photo'] : '';
$x     = (int) $user['photo_x'];

// Social profiles become round buttons, everything else goes in the numbered list.
$socials = $works = [];
foreach ($links as $l) {
    $host = preg_replace('/^www\./', '', strtolower((string) parse_url($l['url'], PHP_URL_HOST)));
    if (in_array($host, ['instagram.com', 'youtube.com', 'linkedin.com', 'github.com', 'x.com', 'twitter.com', 'facebook.com',
        'tiktok.com', 'threads.net', 't.me', 'wa.me', 'open.spotify.com', 'soundcloud.com'], true)) {
        $socials[] = $l;
    } else {
        $works[] = $l + ['host' => $host];
    }
}
?>
<?= view('meta', [
    'pageTitle' => $name . ' (@' . $user['handle'] . ') | Linkly',
    'desc'      => $user['bio'] !== '' ? $user['bio'] : 'All links from ' . $name . ' on one page.',
    'url'       => $url,
    'index'     => $links !== [],
    'ld'        => ['@context' => 'https://schema.org', '@type' => 'ProfilePage', 'url' => $url,
        'mainEntity' => ['@type' => 'Person', 'name' => $name, 'alternateName' => $user['handle'], 'description' => $user['bio']]],
]) ?>
<link rel="stylesheet" href="/assets/themes/artist.css?v=1">
</head>
<body>
<header class="hero<?= $photo === '' ? ' bare' : '' ?><?= $x > 50 ? ' flip' : '' ?>" style="--x:<?= $x ?>%">
  <?php if ($photo !== ''): ?><img src="<?= esc($photo, 'attr') ?>" alt="<?= esc($name, 'attr') ?>"><?php endif ?>
  <div class="title">
    <?php if ($user['place'] !== ''): ?><p class="place"><?= esc($user['place']) ?></p><?php endif ?>
    <h1><?php foreach ($words as $w): ?><span><?= esc($w) ?></span> <?php endforeach ?></h1>
  </div>
</header>
<main>
  <?php if ($user['bio'] !== ''): ?><p class="bio"><?= nl2br(esc($user['bio'])) ?></p><?php endif ?>

  <?php if ($socials): ?>
  <nav class="socials" aria-label="Social profiles">
    <?php foreach ($socials as $l): ?>
    <a href="/go/<?= (int) $l['id'] ?>" rel="nofollow noopener ugc"><?= esc($l['title']) ?></a>
    <?php endforeach ?>
  </nav>
  <?php endif ?>

  <?php if ($works): ?>
  <h2>Links</h2>
  <ol>
    <?php foreach ($works as $n => $l): ?>
    <li><a href="/go/<?= (int) $l['id'] ?>" rel="nofollow noopener ugc">
      <span class="n"><?= sprintf('%02d', $n + 1) ?></span>
      <span class="t"><?= esc($l['title']) ?><small><?= esc($l['host']) ?></small></span>
      <span class="go" aria-hidden="true">&#8599;</span>
    </a></li>
    <?php endforeach ?>
  </ol>
  <?php endif ?>

  <footer>
    <a href="/">linkly.page</a>
    <p><a href="/privacy">Privacy</a></p>
  </footer>
</main>
</body>
</html>
