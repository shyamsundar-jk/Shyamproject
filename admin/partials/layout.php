<?php defined('LTJ_ROOT') || exit;
$newCount = 0;
try { $newCount = (int)$pdo->query("SELECT COUNT(*) FROM ltj_enquiries WHERE status = 'new'")->fetchColumn(); } catch (Throwable $e) {}
$menu = [
  'Overview' => [
    'dashboard' => ['fa-gauge-high', 'Dashboard', 'index.php?view=dashboard'],
    'enquiries' => ['fa-inbox', 'Enquiries & Leads', 'index.php?view=enquiries'],
  ],
  'CMS Sections' => [
    'projects' => ['fa-building', 'Projects Portfolio', 'index.php?view=projects'],
    'services' => ['fa-helmet-safety', 'Services', 'index.php?view=services'],
    'testimonials' => ['fa-comments', 'Testimonials & Reviews', 'index.php?view=testimonials'],
    'stats' => ['fa-chart-simple', 'Key Numbers', 'index.php?view=content&c=stats'],
    'clients' => ['fa-handshake', 'Clients & Partners', 'index.php?view=content&c=clients'],
    'certifications' => ['fa-certificate', 'Certifications', 'index.php?view=content&c=certifications'],
    'team' => ['fa-people-group', 'Team', 'index.php?view=content&c=team'],
    'posts' => ['fa-newspaper', 'News & Blog', 'index.php?view=content&c=posts'],
    'beforeafter' => ['fa-images', 'Before / After', 'index.php?view=content&c=beforeafter'],
    'subscribers' => ['fa-envelope-open-text', 'Newsletter Subscribers', 'index.php?view=subscribers'],
  ],
  'Settings & Media' => [
    'rates' => ['fa-calculator', 'Calculator Rates', 'index.php?view=rates'],
    'appearance' => ['fa-photo-film', 'Hero & Page Banners', 'index.php?view=appearance'],
    'company' => ['fa-address-card', 'Company Contact Info', 'index.php?view=company'],
    'account' => ['fa-shield-halved', 'Account & Security', 'index.php?view=account'],
  ],
];
$currCol = $_GET['c'] ?? '';
$active = ['project' => 'projects', 'enquiry' => 'enquiries'][$view] ?? ($view === 'content' ? $currCol : $view);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#0F243A">
  <title><?= e($title) ?> | LTJ Admin</title>
  <link rel="icon" href="../assets/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Tamil:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="../css/admin.css?v=20261123c">
</head>
<body class="app">
  <aside class="sidebar" id="sidebar" aria-label="Admin navigation">
    <a class="brand" href="index.php"><span class="mark"><i class="fa-solid fa-house-chimney" aria-hidden="true"></i></span>
      <div><strong>LTJ Construction</strong><small>Content Manager</small></div></a>
    <nav>
      <?php foreach ($menu as $group => $items): ?>
        <p class="nav-group"><?= e($group) ?></p>
        <?php foreach ($items as $k => [$icon, $label, $url]): ?>
          <a href="<?= e($url) ?>" <?= $active === $k ? 'aria-current="page"' : '' ?>>
            <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><span><?= e($label) ?></span>
            <?php if ($k === 'enquiries' && $newCount): ?><b class="badge" aria-label="<?= $newCount ?> new"><?= $newCount ?></b><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <a class="side-site" href="../" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> View website</a>
  </aside>
  <div class="scrim" data-close-menu></div>

  <div class="main">
    <header class="topbar">
      <button class="menu-btn" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Open menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
      <div class="crumbs"><span>Admin</span> <i class="fa-solid fa-chevron-right" aria-hidden="true"></i> <strong><?= e($title) ?></strong></div>
      <div class="top-actions">
        <a class="icon-btn" href="?view=enquiries&status=new" title="New enquiries" aria-label="New enquiries: <?= $newCount ?>"><i class="fa-regular fa-bell" aria-hidden="true"></i><?php if ($newCount): ?><b class="dot"></b><?php endif; ?></a>
        <span class="user"><span class="avatar"><?= e(strtoupper(substr((string)($_SESSION['admin'] ?? 'A'), 0, 1))) ?></span><span class="uname"><?= e((string)($_SESSION['admin'] ?? '')) ?></span></span>
        <form method="post" class="logout"><?= csrf_field() ?><input type="hidden" name="action" value="logout">
          <button type="submit" title="Log out"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span> Log out</span></button></form>
      </div>
    </header>

    <main class="wrap" id="main">
      <h1><?= e($title) ?></h1>
      <?php if ($flash): ?><p class="alert success" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?= e($flash) ?></p><?php endif; ?>
      <?php if ($error): ?><p class="alert error" role="alert"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> <?= e($error) ?></p><?php endif; ?>
      <?php
        $file = __DIR__ . '/view-' . preg_replace('/[^a-z]/', '', $view) . '.php';
        if (!isset($pdo)) echo '<p class="empty">Database unavailable. Start MySQL in XAMPP and reload.</p>';
        elseif (is_file($file)) require $file;
        else require __DIR__ . '/view-dashboard.php';
      ?>
    </main>
  </div>

  <script src="../js/config.js"></script>
  <?php if (in_array($view, ['content', 'texts'], true)): ?><script src="../js/data.js"></script><script src="../js/i18n.js"></script><?php endif; ?>
  <script>
    // Prefill empty fields with the website defaults from js/config.js
    document.querySelectorAll('[data-default]').forEach(function (el) {
      if (el.value !== '') return;
      var v = el.dataset.default.split('.').reduce(function (o, k) { return o ? o[k] : undefined; }, window.LTJ_CONFIG);
      if (v !== undefined) el.value = el.dataset.scale ? Math.round(v * el.dataset.scale * 1000) / 1000 : v;
    });
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
      f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });
    // Mobile sidebar
    var btn = document.querySelector('.menu-btn');
    function setMenu(open) { document.body.classList.toggle('menu-open', open); btn.setAttribute('aria-expanded', String(open)); }
    btn.addEventListener('click', function () { setMenu(!document.body.classList.contains('menu-open')); });
    document.querySelector('[data-close-menu]').addEventListener('click', function () { setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
    // Copy-to-clipboard buttons (media library)
    document.querySelectorAll('[data-copy]').forEach(function (b) {
      b.addEventListener('click', function () {
        if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(function () { b.textContent = 'Copied!'; setTimeout(function () { b.textContent = 'Copy path'; }, 1500); });
      });
    });
  </script>
</body>
</html>
