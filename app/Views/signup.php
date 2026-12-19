<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<form class="card narrow" method="post" action="/signup">
  <h2>Create your page</h2>
  <?= view('errors_list', ['errors' => $errors]) ?>
  <?= csrf_field() ?>
  <label>Your name on linkly.page
    <span class="prefix"><em>linkly.page/</em><input name="handle" required pattern="[A-Za-z0-9_]{3,30}" autocapitalize="none" value="<?= esc(service('request')->getPost('handle') ?? service('request')->getGet('handle') ?? '', 'attr') ?>"></span></label>
  <label>Email<input type="email" name="email" required autocomplete="email" value="<?= esc(service('request')->getPost('email') ?? '', 'attr') ?>"></label>
  <label>Password<input type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
  <?php if ($needsInvite): ?><label>Invite code<input name="invite" required autocomplete="off"></label><?php endif ?>
  <button class="btn">Create page</button>
  <p class="muted">By creating a page you agree to our <a href="/terms">terms</a>, <a href="/privacy">privacy policy</a> and <a href="/data-policy">data policy</a>.</p>
  <p class="muted">Already have one? <a href="/login">Log in</a></p>
</form>
<?= $this->endSection() ?>
