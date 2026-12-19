<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<?php helper('platform');
$in   = (bool) session('uid');
$tile = static fn ($c, $i) => '<span class="tile ' . $c . '">' . glyph($i) . '</span>';
$claim = static function (string $id) use ($in) {
    if ($in) {
        return '<a class="btn big" href="/dashboard">Go to your links</a>';
    }
    return '<form class="claimbox" method="get" action="/signup"><label for="' . $id . '">linkly.page/</label>'
        . '<input id="' . $id . '" name="handle" placeholder="yourname" pattern="[A-Za-z0-9_]{3,30}" autocapitalize="none" autocomplete="off">'
        . '<button class="btn">Start</button></form>';
}; ?>
<section class="hero">
  <div class="float" aria-hidden="true">
    <div class="chip c1 yellow"><?= $tile('yellow', 'shop') ?><p>Support my art</p><span class="act">Support</span></div>
    <div class="chip c2 red"><?= $tile('red', 'play') ?><p>Gadget reviews</p><span class="act">Watch</span></div>
    <div class="chip c3 orange"><?= $tile('orange', 'pen') ?><p>My new post</p><small>Read it</small></div>
    <div class="chip c4 blue"><?= $tile('blue', 'cal') ?><p>Book a session</p><span class="act">Book</span></div>
  </div>
  <h1>All your links in <em>one</em> place.</h1>
  <p>Add your social pages, videos and shop to one page. Then share one link.</p>
  <?= $claim('claim') ?>
  <?php if (! $in): ?><small>You need an invite code to sign up.</small><?php endif ?>
</section>

<div class="marquee" aria-hidden="true"><div>
  <?php for ($n = 0; $n < 2; $n++): foreach ([['red','play','YouTube'],['pink','photo','Instagram'],['green','chat','WhatsApp'],['green','music','Spotify'],['grey','code','GitHub'],['blue','cal','Calendly'],['orange','pen','Substack'],['blue','chat','Telegram'],['blue','mail','Email'],['violet','link','Your website']] as [$c, $i, $label]): ?>
    <span><?= $tile($c, $i) ?><?= $label ?></span>
  <?php endforeach; endfor ?>
</div></div>

<section class="sec" id="features">
  <h2>One page for<br>everything.</h2>
  <p class="lead">Easy to make. Easy to share.</p>
</section>

<section class="bento">
  <div class="box looks">
    <h3>Pick your style</h3><p>Light, dark or purple.</p>
    <div class="minis" aria-hidden="true"><?php foreach (['light', 'dark', 'purple'] as $t): ?>
      <div class="mini <?= $t ?>"><b></b><u></u><i></i><i></i><i></i></div>
    <?php endforeach ?></div>
  </div>
  <div class="box red tall">
    <?= $tile('red', 'play') ?><h3>Your videos</h3><p>Show your latest video.</p>
    <svg class="art" viewBox="0 0 200 130" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="200" height="130" fill="#2b1055"/><circle cx="145" cy="48" r="22" fill="#ffd166"/><path d="M0 100 55 52l40 36 30-22 75 54v10H0z" fill="#7b2cbf"/><path d="M0 118 60 84l55 34 40-18 45 24v6H0z" fill="#f72585"/><circle cx="100" cy="65" r="19" fill="#fff"/><path d="M94 55v20l17-10z" fill="#f40407"/></svg>
  </div>
  <div class="box blue tall">
    <?= $tile('blue', 'cal') ?><h3>Bookings</h3><p>Let people book you.</p>
    <div class="days" aria-hidden="true"><?php for ($d = 1; $d <= 28; $d++): ?><i class="<?= in_array($d, [3, 9, 12, 17, 24, 26], true) ? 'on' : '' ?>"><?= $d ?></i><?php endfor ?></div>
  </div>
  <div class="box wide">
    <h3>See your clicks</h3>
    <ul class="bars" aria-label="Example click counts"><?php foreach ([['Watch my videos', 128, 100, 'red'], ['Instagram', 86, 67, 'pink'], ['My shop', 41, 34, 'orange']] as [$label, $n, $w, $c]): ?>
      <li class="<?= $c ?>"><span style="width:<?= $w ?>%"></span><b><?= $label ?></b><em><?= $n ?></em></li>
    <?php endforeach ?></ul>
  </div>
  <div class="box grey">
    <h3>Drag to move</h3>
    <div class="shuffle" aria-hidden="true"><i></i><i></i><i></i></div>
  </div>
  <div class="box green">
    <h3>Put it in your bio</h3>
    <span class="pill">linkly.page/<b>you</b></span>
  </div>
</section>

<section class="sec" id="how">
  <h2>3 easy steps</h2>
  <ol class="steps">
    <li><b>1</b><h3>Pick a name</h3><p>Sign up with your invite code.</p></li>
    <li><b>2</b><h3>Add links</h3><p>Paste a link and name it.</p></li>
    <li><b>3</b><h3>Share</h3><p>Send your page to anyone.</p></li>
  </ol>
</section>

<section class="sec faq" id="faq">
  <h2>Questions</h2>
  <?php foreach ([
      ['Who can sign up?', 'Anyone 18 or older with an invite code.'],
      ['What can I add?', 'Websites, email and phone numbers.'],
      ['Do you track visitors?', 'No. We only count views and clicks. No ads.'],
      ['Can I delete my page?', 'Yes. Use the button at the bottom of your dashboard.'],
  ] as [$q, $a]): ?>
    <details><summary><?= $q ?></summary><p><?= $a ?></p></details>
  <?php endforeach ?>
</section>

<section class="sec">
  <div class="closing">
    <h2>Ready to start?</h2>
    <p>Pick your name now.</p>
    <?= $claim('claim2') ?>
  </div>
</section>
<?= $this->endSection() ?>
