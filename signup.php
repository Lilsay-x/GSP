<?php
require_once __DIR__ . '/includes/lang.php';
$page_title = t('meta_title_signup');
$body_class = 'page-auth';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'user';
    $allowed_roles = ['user', 'collector', 'company', 'admin'];

    if ($fullname === '' || $email === '' || $username === '' || $password === '') {
        $error = t('signup_error_empty');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = t('signup_error_email');
    } elseif (!in_array($role, $allowed_roles, true)) {
        $role = 'user';
    }

    if ($error === '' && in_array($role, $allowed_roles, true)) {
        // TODO: replace with real persistence (database insert).
        // Example:
        //   $hash = password_hash($password, PASSWORD_DEFAULT);
        //   $stmt = $pdo->prepare('INSERT INTO users (fullname, email, username, password_hash, role) VALUES (?,?,?,?,?)');
        //   $stmt->execute([$fullname, $email, $username, $hash, $role]);
        $_SESSION['user'] = $username;
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
$selected_role = $_POST['role'] ?? 'user';
?>

<main class="auth-main">
  <div class="auth-card auth-card-signup">

    <!-- Left visual panel -->
    <aside class="auth-side auth-side-signup" aria-hidden="true">
      <div class="auth-side-content">
        <h2 class="auth-side-title auth-side-title-sm"><?= t('brand') ?></h2>
        <small class="auth-side-sub"><?= t('brand_sub') ?></small>
        <blockquote class="auth-quote"><?= t('signup_quote') ?></blockquote>
        <div class="quote-dots" aria-hidden="true"><span class="on"></span><span></span><span></span></div>
        <span class="badge badge-sky auth-joined"><?= t('signup_joined') ?></span>
      </div>
    </aside>

    <!-- Form panel -->
    <section class="auth-form-panel">
      <h1><?= t('signup_title') ?></h1>
      <p class="auth-lead"><?= t('signup_lead') ?></p>

      <?php if ($error): ?>
        <div class="form-error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" action="signup.php" novalidate>
        <div class="field">
          <label for="fullname"><?= t('signup_name') ?></label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </span>
            <input type="text" id="fullname" name="fullname" placeholder="<?= t('signup_name_ph') ?>" autocomplete="name" required
                   value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">
          </div>
        </div>

        <div class="field">
          <label for="email"><?= t('signup_email') ?></label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            </span>
            <input type="email" id="email" name="email" placeholder="<?= t('signup_email_ph') ?>" autocomplete="email" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="username"><?= t('signup_username') ?></label>
            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg>
              </span>
              <input type="text" id="username" name="username" placeholder="<?= t('signup_username_ph') ?>" autocomplete="username" required
                     value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
          </div>

          <div class="field">
            <label for="password"><?= t('signup_password') ?></label>
            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
              </span>
              <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="new-password" required>
              <button type="button" class="pw-toggle" data-target="password"
                      aria-label="<?= t('show_password') ?>"
                      data-label-show="<?= t('show_password') ?>"
                      data-label-hide="<?= t('hide_password') ?>">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
        </div>

        <fieldset class="role-picker">
          <legend><?= t('signup_role') ?></legend>
          <div class="role-grid">
            <label class="role-option">
              <input type="radio" name="role" value="user" <?= $selected_role === 'user' ? 'checked' : '' ?>>
              <span class="role-card">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                <?= t('role_user') ?>
              </span>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="collector" <?= $selected_role === 'collector' ? 'checked' : '' ?>>
              <span class="role-card">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                <?= t('role_collector') ?>
              </span>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="company" <?= $selected_role === 'company' ? 'checked' : '' ?>>
              <span class="role-card">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2"/></svg>
                <?= t('role_company') ?>
              </span>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="admin" <?= $selected_role === 'admin' ? 'checked' : '' ?>>
              <span class="role-card">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5Z"/></svg>
                <?= t('role_admin') ?>
              </span>
            </label>
          </div>
        </fieldset>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
          <?= t('signup_btn') ?> <span aria-hidden="true">→</span>
        </button>
      </form>

      <p class="auth-switch">
        <?= t('signup_have') ?> <a href="login.php"><?= t('signup_signin') ?></a>
      </p>

      <div class="auth-legal">
        <a href="#"><?= t('footer_privacy') ?></a>
        <a href="#"><?= t('footer_terms') ?></a>
        <span>© <?= date('Y') ?> <?= t('brand') ?></span>
      </div>
    </section>
  </div>
</main>

<script src="assets/js/main.js"></script>
</body>
</html>
