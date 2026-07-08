<?php
require_once __DIR__ . '/includes/lang.php';
$page_title = t('meta_title_home');
$body_class = 'page-home';
require __DIR__ . '/includes/header.php';
?>

<main>

  <!-- ============ HERO ============ -->
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="badge badge-sky"><?= t('hero_badge') ?></span>
        <h1 class="hero-title">
          <?= t('hero_title_1') ?><br>
          <span class="text-gradient"><?= t('hero_title_2') ?></span>
        </h1>
        <p class="hero-lead"><?= t('hero_lead') ?></p>
        <div class="hero-actions">
          <a href="signup.php" class="btn btn-primary btn-lg"><?= t('hero_cta') ?> <span aria-hidden="true">→</span></a>
          <a href="login.php" class="btn btn-outline btn-lg"><?= t('hero_cta_2') ?></a>
        </div>
      </div>

      <div class="hero-visual" aria-hidden="true">
        <div class="hero-illustration">
          <svg viewBox="0 0 420 340" role="img" aria-label="">
            <defs>
              <linearGradient id="gSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#BDEDF6"/><stop offset="1" stop-color="#7DD8F0"/>
              </linearGradient>
              <linearGradient id="gLeaf" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#34C759"/><stop offset="1" stop-color="#0B4A26"/>
              </linearGradient>
            </defs>
            <rect x="0" y="0" width="420" height="340" rx="28" fill="url(#gSky)"/>
            <!-- skyline -->
            <g fill="#EAF6EE" opacity="0.9">
              <rect x="52" y="96" width="46" height="130" rx="6"/>
              <rect x="112" y="66" width="56" height="160" rx="6"/>
              <rect x="252" y="86" width="50" height="140" rx="6"/>
              <rect x="312" y="116" width="44" height="110" rx="6"/>
            </g>
            <!-- bowl / earth -->
            <path d="M60 226 q150 96 300 0 l-20 44 q-130 72 -260 0 Z" fill="url(#gLeaf)"/>
            <!-- big leaves -->
            <g>
              <path d="M186 208 C150 148 168 96 210 70 C252 96 270 148 234 208 Q210 232 186 208 Z" fill="#1E8A46"/>
              <path d="M210 78 L210 214" stroke="#EAF6EE" stroke-width="5" stroke-linecap="round"/>
              <path d="M132 214 C110 176 118 142 146 122 C176 140 184 176 162 214 Q147 230 132 214 Z" fill="#34C759"/>
              <path d="M278 214 C256 176 264 142 292 122 C322 140 330 176 308 214 Q293 230 278 214 Z" fill="#34C759"/>
            </g>
            <!-- recycle mark -->
            <circle cx="210" cy="252" r="24" fill="#EAF6EE"/>
            <path d="M210 240 l8 12 h-16 Z M198 262 l6 -10 8 14 h-10 Z M222 262 l-6 -10 -8 14 h10 Z" fill="#0B4A26"/>
          </svg>
        </div>

        <div class="floating-pill" role="status">
          <span class="pill-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="20" height="20"><circle cx="12" cy="12" r="12" fill="#0B4A26"/><path d="M12 5c3.4 2 4.8 4.7 4.8 7.4A4.8 4.8 0 0 1 7.2 12.4C7.2 9.7 8.6 7 12 5Z" fill="#8FE07A"/></svg>
          </span>
          <span class="pill-text">
            <small><?= t('live_impact') ?></small>
            <strong><?= t('tons_today') ?></strong>
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FEATURES ============ -->
  <section class="features" id="features">
    <div class="container">
      <div class="section-head">
        <span class="badge badge-green"><?= t('feat_eyebrow') ?></span>
        <h2><?= t('feat_title') ?></h2>
        <p><?= t('feat_lead') ?></p>
      </div>

      <div class="bento">
        <article class="card card-wide">
          <div class="card-icon icon-green" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2Z"/><circle cx="12" cy="13" r="4"/></svg>
          </div>
          <div class="card-body">
            <h3><?= t('feat1_title') ?></h3>
            <p><?= t('feat1_text') ?></p>
          </div>
          <div class="card-phone" aria-hidden="true">
            <div class="phone">
              <div class="phone-screen">
                <span class="phone-title">WASTE<br>REPORTING</span>
                <span class="phone-hex"></span>
                <span class="phone-caption">safe work</span>
              </div>
            </div>
          </div>
        </article>

        <article class="card card-sky">
          <div class="card-icon icon-sky" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </div>
          <div class="card-body">
            <h3><?= t('feat2_title') ?></h3>
            <p><?= t('feat2_text') ?></p>
            <a class="card-link" href="#"><?= t('feat2_link') ?> <span aria-hidden="true">↗</span></a>
          </div>
        </article>

        <article class="card">
          <div class="card-icon icon-teal" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-6 4 3 5-8"/></svg>
          </div>
          <div class="card-body">
            <h3><?= t('feat3_title') ?></h3>
            <p><?= t('feat3_text') ?></p>
          </div>
        </article>

        <article class="card card-points">
          <div class="points-panel" aria-hidden="true">
            <div class="points-row">
              <span><?= t('points_label') ?></span>
              <strong>4,850</strong>
            </div>
            <div class="points-bar"><span style="width:72%"></span></div>
            <small><?= t('points_level') ?></small>
          </div>
          <div class="card-body">
            <h3><?= t('feat4_title') ?></h3>
            <p><?= t('feat4_text') ?></p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ STATS ============ -->
  <section class="stats">
    <div class="container stats-grid">
      <div class="stat stat-green">
        <strong class="counter" data-target="5000" data-suffix="+">0</strong>
        <span><?= t('stat1_label') ?></span>
      </div>
      <div class="stat stat-blue">
        <strong class="counter" data-target="2500" data-suffix="+">0</strong>
        <span><?= t('stat2_label') ?></span>
      </div>
      <div class="stat stat-sky">
        <strong class="counter" data-target="10000" data-suffix="+">0</strong>
        <span><?= t('stat3_label') ?></span>
      </div>
    </div>
  </section>

  <!-- ============ STEPS ============ -->
  <section class="steps">
    <div class="container steps-panel">
      <div class="section-head">
        <h2><?= t('steps_title') ?></h2>
        <p><?= t('steps_lead') ?></p>
      </div>

      <ol class="steps-grid">
        <li class="step">
          <span class="step-num">01</span>
          <h3><?= t('step1_title') ?></h3>
          <p><?= t('step1_text') ?></p>
        </li>
        <li class="step">
          <span class="step-num">02</span>
          <h3><?= t('step2_title') ?></h3>
          <p><?= t('step2_text') ?></p>
        </li>
        <li class="step">
          <span class="step-num">03</span>
          <h3><?= t('step3_title') ?></h3>
          <p><?= t('step3_text') ?></p>
        </li>
      </ol>

      <div class="steps-cta">
        <a href="signup.php" class="btn btn-primary btn-lg"><?= t('steps_cta') ?></a>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
