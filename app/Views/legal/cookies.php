<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<article class="legal">
<h1>Cookie policy</h1><p class="muted">Last updated 19 December 2026</p>
<p>A cookie is a small file a website saves in your browser. This site uses only the cookies it needs to work. There are no advertising, analytics or tracking cookies, so we do not ask you to accept them.</p>
<table>
<tr><th>Cookie</th><th>What it does</th><th>How long it lasts</th></tr>
<tr><td>ci_session</td><td>Keeps you signed in and shows you messages such as "Link saved".</td><td>Two hours</td></tr>
<tr><td>csrf_cookie_name</td><td>Protects forms so another website cannot submit them as you.</td><td>Two hours</td></tr>
</table>
<h2>Managing cookies</h2>
<p>You can delete or block cookies in your browser settings. Public pages can still be read, but signing up and logging in will not work without them.</p>
<p>Questions: <a href="mailto:hello@example.com">hello@example.com</a>.</p>
</article>
<?= $this->endSection() ?>
