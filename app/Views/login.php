<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<form class="card narrow" method="post" action="/login">
  <h2>Log in</h2>
  <?= view('errors_list', ['errors' => $errors]) ?>
  <?= csrf_field() ?>
  <label>Email<input type="email" name="email" required autocomplete="email"></label>
  <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
  <button class="btn">Log in</button>
  <p class="muted">New here? <a href="/signup">Create your page</a></p>
</form>
<?= $this->endSection() ?>
