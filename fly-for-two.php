<?php
require __DIR__ . '/includes/bootstrap.php';

// Attribution: ?src=qr_ground&pt=...&town=...&slot=...  and  ?ref=CODE
competition_landing_context();
$src      = source_data();
$refCode  = $_SESSION['ref_by'] ?? '';
$referrer = $refCode ? entrant_by_ref($refCode) : null;
$me       = current_entrant();
$state    = comp_state();
$final    = draw_by_key('final');
$eventDay = draw_by_key('event_day');
$prizes   = prize_lines($final);
$towns    = lines((string) setting('towns'));
$flyOpts  = lines((string) setting('travel_options'));
$leaders  = public_leaderboard(10);
$shareCap = (int) setting('share_bonus_cap');
$winners  = q("SELECT d.title, d.prize_description, p.full_name, p.town
               FROM draws d
               JOIN draw_runs r ON r.draw_id = d.id AND r.outcome = 'confirmed'
               JOIN entrants p ON p.id = r.selected_entrant_id
               WHERE d.status = 'published' ORDER BY d.scheduled_for")->fetchAll();

$page_title       = $state === 'closed'
    ? setting('comp_name') . ' has closed — winners announced | GMF × ACSA'
    : setting('comp_name') . ' — Win ' . setting('prize_headline') . ' | GMF × ACSA';
$meta_description = $state === 'closed'
    ? 'FLY FOR TWO has closed. Entries and link opens closed on ' . fmt_date(setting('comp_close_at'), 'j F Y') . '. Thank you to everyone who entered — the winners are announced here.'
    : 'FLY FOR TWO is back. Entered before? Please enter again. Win a getaway for two + R1,500 cash — return flights, accommodation and ground transfers. Entries close ' . fmt_date(setting('comp_close_at'), 'j F Y') . '.';
$og_image         = url('assets/img/competition/relaunch/relaunch-share-1080x1080-dec.jpg');
$nav_active       = 'fly';
$extra_css        = ['assets/css/comp.css'];
$extra_js         = ['assets/js/enter.js'];
$needs_turnstile  = true;
$show_logo_ticker = true;
require __DIR__ . '/includes/header.php';
?>

<!-- ═══════════════ RELAUNCH BANNER ═══════════════ -->
<?php if ($state !== 'closed'): ?>
<section class="relaunch-banner">
  <a href="#entryCard" class="relaunch-banner-link">
    <picture>
      <source media="(max-width: 760px)" srcset="<?= e(url('assets/img/competition/relaunch/relaunch-banner-750x900-dec.jpg')) ?>" width="750" height="900">
      <img src="<?= e(url('assets/img/competition/relaunch/relaunch-banner-1600x500-dec.jpg')) ?>" width="1600" height="500" alt="FLY FOR TWO is back. Entered before? Please enter again. Win a getaway for two plus R1,500 cash: return flights, accommodation and ground transfers. Entries close <?= e(fmt_date(setting('comp_close_at'), 'j F Y')) ?>. Enter now." fetchpriority="high">
    </picture>
  </a>
  <p class="relaunch-banner-small"><a href="<?= e(url('flyfortwo/terms')) ?>">T's &amp; C's apply.</a></p>
</section>
<?php endif; ?>

<section class="ff-hero grain">
  <img class="ff-hero-bg" src="<?= e(url('assets/img/gallery/airport-terminal.jpg')) ?>" alt="" fetchpriority="high">
  <div class="wrap ff-layout">

    <div class="ff-intro">
      <div class="ff-badge"><?= e(setting('hero_kicker')) ?></div>
      <?php if ($state === 'closed'): ?>
      <h1 class="display huge">FLY FOR TWO has <span class="serif-i">closed.</span></h1>
      <p class="lede">Thank you to everyone who entered. Entries and link opens closed on <?= e(fmt_date(setting('comp_close_at'), 'j F Y')) ?>. The leaderboard was frozen at that point and the winners are announced here.</p>
      <p style="margin-top:18px;"><a class="text-link" href="<?= e(url('flyfortwo/terms')) ?>">T's &amp; C's <i class="fa-solid fa-arrow-right"></i></a></p>
      <?php else: ?>
      <h1 class="display huge">FLY FOR TWO is <span class="serif-i">back.</span></h1>
      <p class="relaunch-again">Entered before? Please enter again.</p>
      <p class="lede"><?= e(setting('hero_text')) ?></p>
      <p class="relaunch-close">Entries close <strong><?= e(fmt_date(setting('comp_close_at'), 'j F Y')) ?></strong></p>
      <p style="margin-top:18px;"><a class="text-link" href="<?= e(url('flyfortwo/how-to-enter')) ?>">How to enter, step by step <i class="fa-solid fa-arrow-right"></i></a></p>
      <?php endif; ?>
      <?php if ($referrer && (!$me || (int) $me['id'] !== (int) $referrer['id'])): ?>
        <p class="ff-invited"><i class="fa-solid fa-user-plus"></i> <?= e(short_name($referrer['full_name'])) ?> invited you to enter.</p>
      <?php endif; ?>
    </div>

    <!-- ── Entry card ───────────────────────────── -->
    <div class="ff-card-col">
      <?php include __DIR__ . '/includes/entry-card.php'; ?>
    </div>

    <!-- ── Prize ───────────────────────────── -->
    <div class="ff-details">
      <div class="ff-prize">
        <div class="ff-prize-label">What you win</div>
        <div class="ff-prize-title"><?= e(setting('prize_headline')) ?></div>
        <ul>
          <?php foreach ($prizes as $p): ?><li><span class="dot"></span><?= e($p) ?></li><?php endforeach; ?>
        </ul>
        <i class="fa-solid fa-plane ff-prize-plane" aria-hidden="true"></i>
      </div>
      <?php $placesClass = ''; include __DIR__ . '/includes/prize-places.php'; ?>
      <figure class="moyeni-render ff-moyeni"><img src="<?= e(url('assets/img/acsa/moyeni-3d.jpg')) ?>" width="1127" height="754" alt="Moyeni, the Airports Company South Africa mascot" loading="lazy"></figure>
    </div>
  </div>
</section>

<!-- ═══════════════ HOW IT WORKS ═══════════════ -->
<?php $bandAnchors = true; include __DIR__ . '/includes/event-band.php'; ?>

<section class="section on-paper">
  <div class="wrap">
    <span class="kicker reveal" style="color:var(--orange-deep)">How it works</span>
    <h2 class="display big reveal" style="margin:18px 0 50px;">Three steps to <span class="serif-i" style="color:var(--orange-deep)">take-off</span></h2>
    <div class="ff-steps">
      <div class="ff-step reveal"><span class="n">01</span><h3>Enter</h3><p>Your name, cellphone, email and one quick travel question. Scan a GMF QR code or enter right here.</p></div>
      <div class="ff-step reveal reveal-d1"><span class="n">02</span><h3>Verify</h3><p>We email you a 6-digit code. Your entry only counts once it's confirmed — one per phone number.</p></div>
      <div class="ff-step reveal reveal-d2"><span class="n">03</span><h3>Share</h3><p>Send your personal link on WhatsApp and everywhere else. Every different person who opens it adds 1 to your score. The top score wins the Grand Prize, the runner-up the Second Prize.</p></div>
    </div>
  </div>
</section>

<!-- ═══════════════ LEADERBOARD ═══════════════ -->
<section class="section" id="leaderboard">
  <div class="wrap ff-lead-grid">
    <div>
      <span class="kicker reveal">Leaderboard</span>
      <h2 class="display big reveal" style="margin-top:18px;">The <span class="serif-i text-orange">leaderboard</span></h2>
      <p class="muted reveal" style="margin-top:18px;max-width:440px;">Ranked by link opens — the number of different people who opened each entrant's personal link. <?php if ($state === 'closed'): ?><strong style="color:var(--text-light)">Entries closed <?= e(fmt_date(setting('comp_close_at'), 'j F Y')) ?> and the board is final — the leader stays secret until the winners are revealed.</strong><?php else: ?><strong style="color:var(--text-light)">Entries close <?= e(fmt_date(setting('comp_close_at'), 'j F Y')) ?> — the leader stays secret until the winners are revealed.</strong> <?= e(setting('referral_reward_text')) ?><?php endif; ?></p>
      <?php if ($me && $state !== 'closed'): ?><a class="btn btn-orange reveal" style="margin-top:22px" href="<?= e(url('flyfortwo/dashboard')) ?>">Get my link</a><?php elseif ($me): ?><a class="btn btn-orange reveal" style="margin-top:22px" href="<?= e(url('flyfortwo/dashboard')) ?>">My dashboard</a><?php endif; ?>
    </div>
    <div class="reveal reveal-d2">
      <?php if ($leaders): ?>
        <ol class="ff-leaders">
          <?php foreach ($leaders as $l): ?>
            <li class="<?= $l['hidden'] ? 'is-hidden' : '' ?>"><span class="rank"><?= $l['hidden'] ? '<i class="fa-solid fa-lock"></i>' : $l['rank'] ?></span><span class="who"><?= e($l['name']) ?><?php if ($l['town']): ?><small><?= e($l['town']) ?></small><?php endif; ?></span><span class="score"><?= $l['hidden'] ? '?' : (int) $l['clicks'] ?> <small>opens</small></span></li>
          <?php endforeach; ?>
        </ol>
      <?php else: ?>
        <div class="ff-leaders-empty"><i class="fa-solid fa-trophy"></i><p>The board is empty — be the first name on it. Enter, share your link, and every person who opens it lifts you up the board.</p></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ═══════════════ PHOTO STRIP ═══════════════ -->
<section class="ff-strip" aria-hidden="true">
  <?php foreach (['activation-22', 'activation-02', 'crowd-night', 'activation-24', 'activation-16', 'performer-stage'] as $img): ?>
    <img src="<?= e(url('assets/img/gallery/' . $img . '.jpg')) ?>" alt="" loading="lazy">
  <?php endforeach; ?>
</section>

<!-- ═══════════════ FAQ ═══════════════ -->
<section class="section on-paper">
  <div class="wrap ff-faq-grid">
    <div>
      <span class="kicker reveal" style="color:var(--orange-deep)">Questions</span>
      <h2 class="display big reveal" style="margin-top:18px;">Good to <span class="serif-i" style="color:var(--orange-deep)">know</span></h2>
    </div>
    <div class="ff-faq reveal">
      <details open><summary>Who can enter?</summary><p>South African residents aged 18 and over. Entry is free. Full rules are in the <a href="<?= e(url('flyfortwo/terms')) ?>">competition terms</a>.</p></details>
      <details><summary>How many times can I enter?</summary><p>Once per phone number and email address. After that, your score grows each time a different person opens your personal link.</p></details>
      <details><summary>I entered before. Do I need to enter again?</summary><p><?php if ($state === 'closed'): ?>Entries are closed, so no further entries can be taken. If you entered and confirmed your email during the competition, your entry and your score stand.<?php else: ?>Yes, please. FLY FOR TWO is back with a bigger prize, so enter again with your details and share your new personal link.<?php endif; ?></p></details>
      <details><summary>Why do I need a verification code?</summary><p>The code confirms that your email is real and that the entry is yours. Unconfirmed entries aren't on the leaderboard and can't win.</p></details>
      <details><summary>When are the winners revealed?</summary><p>Entries and link opens <?= $state === 'closed' ? 'counted until' : 'count until' ?> <?= e(fmt_date(setting('comp_close_at'), 'j F Y, H:i')) ?>.<?= $state === 'closed' ? ' Entries are now closed.' : '' ?> The winners are revealed after entries close: 1st place wins <?= e(setting('prize_headline')) ?> and 2nd place wins the Second Prize.</p></details>
      <details><summary>How is the winner chosen?</summary><p><?= e(setting('draw_reassurance')) ?></p></details>
      <details><summary>What happens to my information?</summary><p>Your details are used to run the competition and are owned by Airports Company South Africa. You'll only get marketing messages if you ticked the optional box. See the <a href="<?= e(url('flyfortwo/privacy')) ?>">privacy notice</a>.</p></details>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
