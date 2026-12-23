<?php
defined('LTJ_ROOT') || exit;
$c = setting_get('company') ?? [];
$val = fn($k) => e((string)($c[$k] ?? ''));
$fields = [
  'phone' => ['Business phone', 'text', '+91 …'],
  'email' => ['Business email', 'email', ''],
  'hours' => ['Working hours', 'text', 'Mon – Sat, 9:00 AM – 7:00 PM'],
  'address' => ['Full business address', 'textarea', 'Leave empty until confirmed'],
  'mapEmbedQuery' => ['Google Maps location (address or "lat,lng")', 'text', 'e.g. 10.7905,78.7047'],
  'facebook' => ['Facebook page URL (optional)', 'url', 'https://facebook.com/…'],
  'instagram' => ['Instagram profile URL (optional)', 'url', 'https://instagram.com/…'],
];
?>
<p class="lead">Contact details shown across the website, footer and click-to-call buttons. Empty fields use the defaults from <code>js/config.js</code>.</p>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="company_save">
  <div class="grid2">
  <?php foreach ($fields as $k => [$label, $type, $ph]): ?>
    <label class="<?= $type === 'textarea' ? 'full' : '' ?>"><?= e($label) ?>
      <?php if ($type === 'textarea'): ?>
        <textarea name="<?= $k ?>" rows="3" placeholder="<?= e($ph) ?>" data-default="company.<?= $k ?>"><?= $val($k) ?></textarea>
      <?php else: ?>
        <input type="<?= $type ?>" name="<?= $k ?>" value="<?= $val($k) ?>" placeholder="<?= e($ph) ?>" data-default="company.<?= $k ?>">
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  </div>
  <button type="submit" class="btn">Save company information</button>
</form>
<p class="small">Note: the structured data (SEO) block in <code>index.html</code> contains the phone and email too – update it there if these change.</p>
