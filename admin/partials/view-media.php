<?php
defined('LTJ_ROOT') || exit;
$files = [];
foreach (['content', 'projects'] as $dir) {
    foreach (glob(LTJ_ROOT . "/uploads/$dir/*.{jpg,jpeg,png,webp}", GLOB_BRACE) ?: [] as $f) {
        $files[] = ['dir' => $dir, 'name' => basename($f), 'size' => filesize($f), 'time' => filemtime($f)];
    }
}
usort($files, fn($a, $b) => $b['time'] <=> $a['time']);
?>
<p class="lead">All photos uploaded to the website. Upload here, then copy the path into any image field (Content, Page Images).</p>
<form method="post" enctype="multipart/form-data" class="card form">
  <?= csrf_field() ?><input type="hidden" name="action" value="media_upload">
  <div class="drop"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
    <p><label for="mf">Choose photos to upload <small>(JPG, PNG or WebP · max 5 MB each)</small></label></p>
    <input id="mf" type="file" name="files[]" accept="image/jpeg,image/png,image/webp" multiple required>
  </div>
  <button class="btn" type="submit"><i class="fa-solid fa-upload" aria-hidden="true"></i> Upload</button>
</form>

<h2><?= count($files) ?> photo<?= count($files) === 1 ? '' : 's' ?></h2>
<?php if (!$files): ?>
  <div class="empty"><i class="fa-regular fa-images big" aria-hidden="true"></i>No photos uploaded yet.</div>
<?php else: ?>
<div class="media-grid">
  <?php foreach ($files as $f): $path = "uploads/{$f['dir']}/{$f['name']}"; ?>
    <figure>
      <img src="../<?= e($path) ?>" alt="" loading="lazy">
      <figcaption>
        <small title="<?= e($path) ?>"><?= e($f['dir'] === 'projects' ? 'Project photo' : 'Content') ?> · <?= round($f['size'] / 1024) ?> KB</small>
        <button type="button" class="copy" data-copy="<?= e($path) ?>">Copy path</button>
        <form method="post" data-confirm="Delete this photo? Pages using it will show a placeholder."><?= csrf_field() ?>
          <input type="hidden" name="action" value="media_delete"><input type="hidden" name="dir" value="<?= e($f['dir']) ?>"><input type="hidden" name="file" value="<?= e($f['name']) ?>">
          <button type="submit" class="link danger">Delete</button></form>
      </figcaption>
    </figure>
  <?php endforeach; ?>
</div>
<?php endif; ?>
