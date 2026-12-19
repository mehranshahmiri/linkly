<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php
$name = $user['name'] ?: $user['handle'];
$url  = base_url($user['handle']);
?>
<?= view('meta', [
    'pageTitle' => $name . ' (@' . $user['handle'] . ') | Linkly',
    'desc'      => $user['bio'] !== '' ? $user['bio'] : 'All links from ' . $name . ' on one page.',
    'url'       => $url,
    'index'     => $links !== [],
    'ld'        => ['@context' => 'https://schema.org', '@type' => 'ProfilePage', 'url' => $url,
        'mainEntity' => ['@type' => 'Person', 'name' => $name, 'alternateName' => $user['handle'], 'description' => $user['bio']]],
]) ?>
<link rel="stylesheet" href="/assets/app.css?v=10">
<script src="/assets/app.js?v=10" defer></script>
</head>
<body class="public <?= esc($user['theme'], 'attr') ?>">
<?php helper('platform'); ?>
<main>
  <div class="avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($user['name'] ?: $user['handle'], 0, 1))) ?></div>
  <h1><?= esc($user['name'] ?: $user['handle']) ?></h1>
  <?php if ($user['bio'] !== ''): ?><p class="bio"><?= nl2br(esc($user['bio'])) ?></p><?php endif ?>
  <div class="items">
  <?php foreach ($links as $l): [$c, $i] = platform($l['url']); ?>
    <a class="item <?= $c ?>" href="/go/<?= (int) $l['id'] ?>" rel="nofollow noopener ugc"><span class="tile <?= $c ?>"><?= glyph($i) ?></span><span class="t"><?= esc($l['title']) ?></span></a>
  <?php endforeach ?>
  </div>
  <?php if (! $links): ?><p class="bio">No links yet.</p><?php endif ?>
  <a class="made" href="/">linkly.page</a>
  <p class="powered"><a href="/privacy">Privacy</a></p>
</main>
</body>
</html>
