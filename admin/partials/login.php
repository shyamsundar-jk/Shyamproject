<?php defined('LTJ_ROOT') || exit; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#0F243A">
  <title>Admin Login | LTJ Construction</title>
  <link rel="icon" href="../assets/images/favicon.svg" type="image/svg+xml">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="../css/admin.css?v=20261120l">
</head>
<body class="login-page">
  <div class="login-art" aria-hidden="true">
    <div><h2>Building Your Dreams with Quality and Trust</h2><p>Manage enquiries, projects and website content for LTJ Construction, Trichy.</p></div>
  </div>
  <div class="login-side">
    <main class="login-card">
      <a class="brand" href="../"><span class="mark"><i class="fa-solid fa-house-chimney" aria-hidden="true"></i></span>
        <div><strong>LTJ Construction</strong><small>Content Manager</small></div></a>
      <h1>Welcome back</h1>
      <p class="small">Sign in to manage your website.</p>
      <?php if ($error): ?><p class="alert error" role="alert"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> <?= e($error) ?></p><?php endif; ?>
      <?php if (env('ADMIN_USERNAME') === '' || env('ADMIN_PASSWORD') === ''): ?>
        <p class="alert warning">Admin login is disabled. Set ADMIN_USERNAME and ADMIN_PASSWORD in the .env file.</p>
      <?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="login">
        <label for="u">Username</label>
        <div class="field"><i class="fa-solid fa-user" aria-hidden="true"></i><input id="u" name="username" type="text" autocomplete="username" required autofocus></div>
        <label for="p">Password</label>
        <div class="field"><i class="fa-solid fa-lock" aria-hidden="true"></i><input id="p" name="password" type="password" autocomplete="current-password" required>
          <button type="button" class="toggle-pw" aria-label="Show password" aria-pressed="false"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></div>
        <button type="submit" class="btn gold"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Sign in</button>
      </form>
      <p class="login-foot"><a href="../"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to website</a></p>
    </main>
  </div>
  <script>
    document.querySelector('.toggle-pw').addEventListener('click', function () {
      var p = document.getElementById('p'), show = p.type === 'password';
      p.type = show ? 'text' : 'password';
      this.setAttribute('aria-pressed', String(show));
      this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      this.firstElementChild.className = 'fa-solid ' + (show ? 'fa-eye-slash' : 'fa-eye');
    });
  </script>
</body>
</html>
