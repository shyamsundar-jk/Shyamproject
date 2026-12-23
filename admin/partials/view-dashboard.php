<?php
defined('LTJ_ROOT') || exit;
$q = fn($sql) => $pdo->query($sql)->fetchColumn();
$total = (int)$q('SELECT COUNT(*) FROM ltj_enquiries');
$new = (int)$q("SELECT COUNT(*) FROM ltj_enquiries WHERE status = 'new'");
$week = (int)$q('SELECT COUNT(*) FROM ltj_enquiries WHERE created_at > NOW() - INTERVAL 7 DAY');
$won = (int)$q("SELECT COUNT(*) FROM ltj_enquiries WHERE status = 'won'");
$projects = (int)$q('SELECT COUNT(*) FROM ltj_projects WHERE published = 1');
$byStatus = $pdo->query('SELECT status, COUNT(*) FROM ltj_enquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$recent = $pdo->query('SELECT id, name, mobile, location, type, status, created_at FROM ltj_enquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
$contentCount = $pdo->query('SELECT collection, COUNT(*) FROM ltj_content GROUP BY collection')->fetchAll(PDO::FETCH_KEY_PAIR);
$company = setting_get('company') ?? [];
$texts = setting_get('i18n') ?? [];
$stageColors = ['new' => '#C89B45', 'contacted' => '#24476D', 'site_visit' => '#5F86B3', 'quotation' => '#7B5CB8', 'won' => '#1F7A4D', 'lost' => '#B3261E', 'closed' => '#9AA3AD'];
$hour = (int)date('G');
$greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

// Go-live checklist (computed from real data)
$checks = [
  ['Real projects added (replaces samples)', $projects > 0, '?view=projects'],
  ['Full business address added', !empty($company['address']), '?view=company'],
  ['Exact map location set', !empty($company['mapEmbedQuery']) && $company['mapEmbedQuery'] !== 'Tiruchirappalli, Tamil Nadu', '?view=company'],
  ['About page: company history filled in', !empty($texts['en']['about.story.p2']), '?view=texts'],
  ['About page: founder details filled in', !empty($texts['en']['about.founder.text']), '?view=texts'],
  ['Admin password changed from .env default', !empty(setting_get('admin_account')['hash']), '?view=account'],
];
$done = count(array_filter($checks, fn($c) => $c[1]));
?>
<p class="lead"><?= $greet ?>, <?= e((string)$_SESSION['admin']) ?>. Here is what's happening on your website.</p>

<div class="stats">
  <a class="stat" href="?view=enquiries&status=new"><span class="ic gold"><i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i></span><div><strong><?= $new ?></strong><span>New enquiries</span></div></a>
  <a class="stat" href="?view=enquiries"><span class="ic navy"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span><div><strong><?= $total ?></strong><span>Total enquiries · <?= $week ?> this week</span></div></a>
  <a class="stat" href="?view=enquiries&status=won"><span class="ic green"><i class="fa-solid fa-handshake" aria-hidden="true"></i></span><div><strong><?= $won ?></strong><span>Won projects</span></div></a>
  <a class="stat" href="?view=projects"><span class="ic red"><i class="fa-solid fa-building" aria-hidden="true"></i></span><div><strong><?= $projects ?></strong><span>Published projects</span></div></a>
</div>

<div class="dash-grid">
  <div>
    <section class="card">
      <div class="card-head"><h2>Latest enquiries</h2><a class="btn ghost sm" href="?view=enquiries">View all</a></div>
      <?php if (!$recent): ?>
        <p class="small">No enquiries yet. Enquiries from the website contact form appear here instantly.</p>
      <?php else: ?>
        <ul class="list">
          <?php foreach ($recent as $r): ?>
            <li><span class="avatar"><?= e(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
              <a class="grow" href="?view=enquiry&id=<?= (int)$r['id'] ?>"><strong><?= e($r['name']) ?></strong><small><?= e($r['location']) ?> · <?= e(date('d M, h:i A', strtotime($r['created_at']))) ?></small></a>
              <span class="pill <?= e($r['status']) ?>"><?= e(ENQUIRY_STAGES[$r['status']] ?? $r['status']) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>

    <section class="card">
      <h2>Enquiry pipeline</h2>
      <?php if ($total): ?>
        <div class="pipeline" role="img" aria-label="Enquiries by stage">
          <?php foreach (ENQUIRY_STAGES as $k => $l): if (empty($byStatus[$k])) continue; ?>
            <span style="width:<?= round($byStatus[$k] / $total * 100, 2) ?>%;background:<?= $stageColors[$k] ?>" title="<?= e($l) ?>: <?= (int)$byStatus[$k] ?>"></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="legend">
        <?php foreach (ENQUIRY_STAGES as $k => $l): ?><span><i style="background:<?= $stageColors[$k] ?>"></i><?= e($l) ?> (<?= (int)($byStatus[$k] ?? 0) ?>)</span><?php endforeach; ?>
      </div>
    </section>
  </div>

  <div>
    <section class="card">
      <h2>Quick actions</h2>
      <div class="quick">
        <a href="?view=project"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add Project</a>
        <a href="?view=item&c=services"><i class="fa-solid fa-helmet-safety" aria-hidden="true"></i> Add Service</a>
        <a href="?view=item&c=testimonials"><i class="fa-solid fa-comment-dots" aria-hidden="true"></i> Add Review</a>
        <a href="?view=appearance"><i class="fa-solid fa-photo-film" aria-hidden="true"></i> Hero & Banners</a>
        <a href="?view=rates"><i class="fa-solid fa-calculator" aria-hidden="true"></i> Calculator Rates</a>
        <a href="index.php?export=enquiries"><i class="fa-solid fa-file-csv" aria-hidden="true"></i> Export CSV</a>
      </div>
    </section>

    <section class="card">
      <div class="card-head"><h2>Go-live checklist</h2><span class="pill <?= $done === count($checks) ? 'won' : 'new' ?>"><?= $done ?>/<?= count($checks) ?></span></div>
      <ul class="check-items">
        <?php foreach ($checks as [$label, $ok, $link]): ?>
          <li><i class="fa-solid <?= $ok ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" aria-hidden="true"></i><span><?= e($label) ?><span class="sr-only"><?= $ok ? ' – done' : ' – to do' ?></span></span>
            <?php if (!$ok): ?><a href="<?= $link ?>">Fix</a><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="card">
      <h2>Website content</h2>
      <ul class="check-items">
        <?php foreach (CMS_COLLECTIONS as $k => $def): $n = (int)($contentCount[$k] ?? 0); ?>
          <li><i class="fa-solid <?= $n ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" aria-hidden="true"></i>
            <span><?= e($def['label']) ?>: <?= $n ? "$n managed in CMS" : 'built-in default' ?></span><a href="?view=content&c=<?= $k ?>">Edit</a></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
