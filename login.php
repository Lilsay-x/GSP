<?php
require_once __DIR__ . '/includes/lang.php';
$page_title = t('meta_title_login');
$body_class = 'page-auth';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = t('login_error_empty');
    } else {
        // TODO: replace with real authentication (database + password_verify()).
        // Example:
        //   $stmt = $pdo->prepare('SELECT id, password_hash, role FROM users WHERE username = ?');
        //   $stmt->execute([$username]);
        //   if ($user && password_verify($password, $user['password_hash'])) { ... }
        $_SESSION['user'] = $username;
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<main class="auth-main">
  <div class="auth-card">

    <!-- Left visual panel -->
    <aside class="auth-side auth-side-login" aria-hidden="true">
      <div class="auth-side-content">
        <span class="badge badge-glass"><?= t('login_side_badge') ?></span>
        <h2 class="auth-side-title"><?= t('brand') ?></h2>
        <p><?= t('login_side_text') ?></p>
      </div>
    </aside>

    <!-- Form panel -->
    <section class="auth-form-panel">
      <h1><?= t('login_title') ?></h1>
      <p class="auth-lead"><?= t('login_lead') ?></p>

      <?php if ($error): ?>
        <div class="form-error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" action="login.php" novalidate>
        <div class="field">
          <label for="username"><?= t('login_username') ?></label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </span>
            <input type="text" id="username" name="username" placeholder="<?= t('login_username_ph') ?>" autocomplete="username" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
          </div>
        </div>

        <div class="field">
          <div class="label-row">
            <label for="password"><?= t('login_password') ?></label>
            <a class="field-link" href="#"><?= t('login_forgot') ?></a>
          </div>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            </span>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" data-target="password"
                    aria-label="<?= t('show_password') ?>"
                    data-label-show="<?= t('show_password') ?>"
                    data-label-hide="<?= t('hide_password') ?>">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
          <?= t('login_btn') ?> <span aria-hidden="true">→</span>
        </button>
      </form>

      <div class="divider"><span><?= t('login_or') ?></span></div>

      <button type="button" class="btn btn-soft btn-block">
        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5a5.6 5.6 0 0 1-2.4 3.7v3h3.9c2.3-2.1 3.5-5.2 3.5-8.8Z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3a7.2 7.2 0 0 1-10.8-3.8H1.2v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 0 1 0-4.6V6.6H1.2a12 12 0 0 0 0 10.8l4.1-3.1Z"/><path fill="#EA4335" d="M12 4.7c1.8 0 3.3.6 4.6 1.8L20 3A12 12 0 0 0 1.2 6.6l4.1 3.1A7.2 7.2 0 0 1 12 4.7Z"/></svg>
        <?= t('login_google') ?>
      </button>

      <p class="auth-switch">
        <?= t('login_no_acct') ?> <a href="signup.php"><?= t('login_signup') ?></a>
      </p>

      <span class="badge badge-sky auth-powered"><?= t('login_powered') ?></span>
    </section>
  </div>
</main>

<script src="assets/js/main.js"></script>
</body>
</html>
