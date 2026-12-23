<?php
defined('LTJ_ROOT') || exit;
$imgs = setting_get('images') ?? [];
$u = fn($id) => "https://images.unsplash.com/photo-$id?auto=format&fit=crop&w=600&q=60";
$defaults = ['home' => $u('1600585154340-be6161a56a0c'), 'about' => $u('1504307651254-35680f356dfd'), 'services' => $u('1541888946425-d81bb19240f5'),
             'projects' => $u('1613490493576-7fde63acd811'), 'calculator' => $u('1503387762-592deb58ef4e'),
             'contact' => $u('1600585154340-be6161a56a0c')];
$src = fn($v) => str_starts_with($v, 'http') ? $v : '../' . $v;
?>
<p class="lead">The large banner photo at the top of each page. Use wide, landscape photos (at least 1600 px wide). Leave empty to keep the current sample photo.</p>
<form method="post" enctype="multipart/form-data" class="card form">
  <?= csrf_field() ?><input type="hidden" name="action" value="appearance_save">
  <?php foreach (SITE_PAGES as $k => $label): $cur = $imgs[$k] ?? ''; ?>
    <div class="page-img">
      <img src="<?= e($cur ? $src($cur) : $defaults[$k]) ?>" alt="">
      <div class="fields">
        <strong><?= e($label) ?> page <?= $cur ? '<span class="pill won">Custom</span>' : '<span class="pill">Sample photo</span>' ?></strong>
        <label class="sr-only" for="up-<?= $k ?>">Upload new photo for <?= e($label) ?></label>
        <input id="up-<?= $k ?>" type="file" name="upload[<?= $k ?>]" accept="image/jpeg,image/png,image/webp">
        <label class="sr-only" for="im-<?= $k ?>">Image path for <?= e($label) ?></label>
        <input id="im-<?= $k ?>" name="img[<?= $k ?>]" value="<?= e($cur) ?>" placeholder="…or paste a path from Media Library / https:// link">
      </div>
    </div>
  <?php endforeach; ?>
  <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save page images</button>
</form>
