<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<?php helper('platform');
$handle = $user['handle'];
$name   = $user['name'] ?: $handle;
$count  = count($links); ?>
<div id="dash">
<?php if ($m = session('ok')): ?><p class="note" role="status"><?= esc($m) ?></p><?php endif ?>
<?php if ($m = session('error')): ?><p class="note bad" role="alert"><?= esc($m) ?></p><?php endif ?>

<div class="editor">
  <div class="card share">
    <div><span class="muted">Your page is live at</span><br><a href="/<?= esc($handle, 'attr') ?>" target="_blank" rel="noopener">linkly.page/<?= esc($handle) ?></a></div>
    <div class="shareacts">
      <button type="button" class="btn small" data-copy="<?= esc(base_url($handle), 'attr') ?>" hidden>Copy link</button>
      <button type="button" class="btn small ghost" data-share="<?= esc(base_url($handle), 'attr') ?>" hidden>Share</button>
    </div>
  </div>

  <div class="stats">
    <div class="card stat"><b><?= (int) $user['views'] ?></b><span>views</span></div>
    <div class="card stat"><b><?= array_sum(array_column($links, 'clicks')) ?></b><span>clicks</span></div>
    <div class="card stat"><b><?= $count ?></b><span>links</span></div>
  </div>

  <form class="card add" method="post" action="/dashboard/links">
    <h2>Add a link</h2>
    <?= csrf_field() ?>
    <div class="row">
      <label>Web address<input name="url" required maxlength="500" placeholder="instagram.com/yourname" autocapitalize="none" autocomplete="off" inputmode="url"></label>
      <label>Title<input name="title" required maxlength="80" placeholder="My Instagram"></label>
    </div>
    <div class="quick" hidden>
      <?php foreach ([['Instagram', 'instagram.com/', 'pink', 'photo'], ['YouTube', 'youtube.com/@', 'red', 'play'], ['WhatsApp', 'wa.me/91', 'green', 'chat'], ['Email', 'mailto:', 'blue', 'mail'], ['Website', 'https://', 'violet', 'link']] as [$label, $prefix, $c, $i]): ?>
        <button type="button" data-title="<?= $label ?>" data-prefix="<?= $prefix ?>"><span class="tile <?= $c ?>"><?= glyph($i) ?></span><?= $label ?></button>
      <?php endforeach ?>
    </div>
    <button class="btn">Add link</button>
  </form>

  <?php if (! $links): ?><p class="empty">No links yet. Add your first one above.</p><?php endif ?>
  <div id="links">
  <?php foreach ($links as $i => $l): [$c, $icon] = platform($l['url']); ?>
    <div class="card link" data-id="<?= (int) $l['id'] ?>">
      <div class="head">
        <button type="button" class="grip" aria-label="Drag to reorder" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h.01M9 12h.01M9 18h.01M15 6h.01M15 12h.01M15 18h.01" stroke-width="3"/></svg></button>
        <span class="tile <?= $c ?>"><?= glyph($icon) ?></span>
        <div class="what"><b><?= esc($l['title']) ?></b><span><?= esc(preg_replace('#^(https?://|mailto:|tel:)#', '', $l['url'])) ?></span></div>
        <span class="clicks"><?= (int) $l['clicks'] ?> clicks</span>
        <button type="button" class="plain edit" aria-expanded="false" hidden>Edit</button>
      </div>
      <div class="more"><div>
        <form method="post" action="/dashboard/links/<?= (int) $l['id'] ?>">
          <?= csrf_field() ?>
          <label>Title<input name="title" required maxlength="80" value="<?= esc($l['title'], 'attr') ?>"></label>
          <label>Web address<input name="url" required maxlength="500" value="<?= esc($l['url'], 'attr') ?>"></label>
          <button class="btn small">Save</button>
        </form>
        <div class="tools">
          <?php foreach (['up' => ['Move up', $i > 0], 'down' => ['Move down', $i < $count - 1]] as $dir => [$label, $can]): ?>
            <?php if ($can): ?><form method="post" action="/dashboard/links/<?= (int) $l['id'] ?>/move/<?= $dir ?>"><?= csrf_field() ?><button class="plain"><?= $label ?></button></form><?php endif ?>
          <?php endforeach ?>
          <form method="post" action="/dashboard/links/<?= (int) $l['id'] ?>/delete" data-confirm><?= csrf_field() ?><button class="plain danger">Delete</button></form>
        </div>
      </div></div>
    </div>
  <?php endforeach ?>
  </div>
  <form id="order" method="post" action="/dashboard/order" hidden><?= csrf_field() ?></form>

  <div class="card photo">
    <h2>Photo</h2>
    <p class="muted">Shown large on the Artist theme.</p>
    <form method="post" action="/dashboard/photo" enctype="multipart/form-data" data-autosave>
      <?= csrf_field() ?>
      <label>Choose a picture<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
      <?php if ($user['photo'] !== ''): ?><label>Move left or right on narrow screens<input type="range" name="photo_x" min="0" max="100" value="<?= (int) $user['photo_x'] ?>"></label><?php endif ?>
      <button class="btn small save">Save photo</button>
    </form>
    <?php if ($user['photo'] !== ''): ?><form method="post" action="/dashboard/photo/remove" data-confirm><?= csrf_field() ?><button class="plain danger">Remove photo</button></form><?php endif ?>
  </div>

  <form class="card profile" method="post" action="/dashboard/profile" data-autosave>
    <h2>Profile and look</h2>
    <?= csrf_field() ?>
    <label>Display name<input name="name" maxlength="60" value="<?= esc($user['name'], 'attr') ?>"></label>
    <label>Short bio<textarea name="bio" maxlength="200" rows="3"><?= esc($user['bio']) ?></textarea></label>
    <label>Location (Artist theme)<input name="place" maxlength="60" value="<?= esc($user['place'], 'attr') ?>"></label>
    <fieldset class="themes"><legend>Theme</legend>
      <?php foreach (\App\Models\UserModel::THEMES as $k => $label): ?>
        <label><input type="radio" name="theme" value="<?= $k ?>"<?= $user['theme'] === $k ? ' checked' : '' ?>><span class="swatch <?= $k ?>"><i></i><i></i></span><?= $label ?></label>
      <?php endforeach ?>
    </fieldset>
    <button class="btn save">Save profile</button>
  </form>

  <div class="card api" id="api">
    <h2>API and AI access</h2>
    <p class="muted">Manage your page from a terminal or an AI assistant. <a href="/developers">How it works</a></p>
    <?php if ($t = session('token')): ?>
      <div class="tokenbox"><code><?= esc($t) ?></code><button type="button" class="btn small" data-copy="<?= esc($t, 'attr') ?>" hidden>Copy</button></div>
      <p class="muted">This is shown only once. Anyone who has it can change your page.</p>
    <?php elseif ($user['api_hash'] !== ''): ?>
      <p class="muted">A token is active.</p>
    <?php endif ?>
    <div class="shareacts">
      <form method="post" action="/dashboard/token"<?= $user['api_hash'] !== '' ? ' data-confirm' : '' ?>><?= csrf_field() ?><button class="btn small"><?= $user['api_hash'] !== '' ? 'Replace token' : 'Create token' ?></button></form>
      <?php if ($user['api_hash'] !== ''): ?><form method="post" action="/dashboard/token/revoke" data-confirm><?= csrf_field() ?><button class="plain danger">Remove token</button></form><?php endif ?>
    </div>
  </div>

  <details class="card danger-zone">
    <summary>Delete my account</summary>
    <form method="post" action="/dashboard/delete" data-native>
      <p class="muted">This removes your page, your links and your account details. It cannot be undone.</p>
      <?= csrf_field() ?>
      <label>Your password<input type="password" name="password" required autocomplete="current-password"></label>
      <button class="plain danger">Delete account</button>
    </form>
  </details>
</div>
</div>

<aside class="preview" aria-label="Preview of your page">
  <button type="button" class="plain close">Close preview</button>
  <div class="phone"><div class="pv <?= esc($user['theme'], 'attr') ?>">
    <div class="avatar" id="pv-av"<?= $user['photo'] !== '' ? ' style="--photo:url(/uploads/' . esc($user['photo'], 'attr') . ');--x:' . (int) $user['photo_x'] . '%"' : '' ?>><?= esc(mb_strtoupper(mb_substr($name, 0, 1))) ?></div>
    <h3 id="pv-name"><?= esc($name) ?></h3>
    <p id="pv-bio" class="bio"><?= esc($user['bio']) ?></p>
    <div id="pv-items" class="items" data-handle="<?= esc($handle, 'attr') ?>">
      <?php foreach ($links as $l): [$c, $icon] = platform($l['url']); ?>
        <div class="item <?= $c ?>"><span class="tile <?= $c ?>"><?= glyph($icon) ?></span><span class="t"><?= esc($l['title']) ?></span></div>
      <?php endforeach ?>
    </div>
    <span class="made">linkly.page</span>
  </div></div>
</aside>
<button type="button" class="btn peek" hidden>Preview</button>
<div id="toast" role="status" aria-live="polite"></div>
<?= $this->endSection() ?>
