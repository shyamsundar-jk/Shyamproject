<?php
defined('LTJ_ROOT') || exit;
$id = (int)($_GET['id'] ?? 0);
$p = ['id' => 0, 'name_en' => '', 'name_ta' => '', 'location_en' => 'Trichy', 'location_ta' => 'திருச்சி', 'type_en' => '', 'type_ta' => '',
      'category' => 'residential', 'status' => 'ongoing', 'area' => '', 'floors' => 1, 'year' => null, 'desc_en' => '', 'desc_ta' => '', 'published' => 1, 'sort_order' => 0];
$images = [];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM ltj_projects WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch() ?: $p;
    $st = $pdo->prepare('SELECT * FROM ltj_project_images WHERE project_id = ? ORDER BY sort_order, id');
    $st->execute([$id]);
    $images = $st->fetchAll();
}
// Keep submitted values if validation failed
if ($error && ($_POST['action'] ?? '') === 'project_save') $p = array_merge($p, array_intersect_key($_POST, $p));
?>
<p><a href="?view=projects">← All projects</a></p>
<form method="post" enctype="multipart/form-data" class="card form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="project_save">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <div class="grid2">
    <label>Project name (English) *<input name="name_en" required maxlength="150" value="<?= e($p['name_en']) ?>"></label>
    <label>Project name (தமிழ்)<input name="name_ta" maxlength="200" value="<?= e($p['name_ta']) ?>" lang="ta"></label>
    <label>Location (English) *<input name="location_en" required maxlength="120" value="<?= e($p['location_en']) ?>"></label>
    <label>Location (தமிழ்)<input name="location_ta" maxlength="160" value="<?= e($p['location_ta']) ?>" lang="ta"></label>
    <label>Project type (English) *<input name="type_en" required maxlength="80" placeholder="e.g. Individual House" value="<?= e($p['type_en']) ?>"></label>
    <label>Project type (தமிழ்)<input name="type_ta" maxlength="120" placeholder="எ.கா. தனி வீடு" value="<?= e($p['type_ta']) ?>" lang="ta"></label>
    <label>Category
      <select name="category"><?php foreach (['residential', 'commercial', 'villa', 'renovation'] as $c): ?><option value="<?= $c ?>" <?= $p['category'] === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option><?php endforeach; ?></select></label>
    <label>Completion status
      <select name="status"><?php foreach (['ongoing', 'completed'] as $s): ?><option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></label>
    <label>Building area<input name="area" maxlength="40" placeholder="e.g. 2,400 sq.ft" value="<?= e($p['area']) ?>"></label>
    <label>Number of floors<input name="floors" type="number" min="1" max="99" value="<?= (int)$p['floors'] ?>"></label>
    <label>Completion year<input name="year" type="number" min="1980" max="2100" placeholder="e.g. 2025" value="<?= e((string)($p['year'] ?? '')) ?>"><small>Shown on Finished Projects. Leave empty if not completed.</small></label>
    <label class="full">Description (English)<textarea name="desc_en" rows="4" maxlength="3000"><?= e($p['desc_en']) ?></textarea></label>
    <label class="full">Description (தமிழ்)<textarea name="desc_ta" rows="4" maxlength="4000" lang="ta"><?= e($p['desc_ta']) ?></textarea></label>
    <label>Display order<input name="sort_order" type="number" value="<?= (int)$p['sort_order'] ?>"><small>Lower numbers appear first.</small></label>
    <label class="check"><input type="checkbox" name="published" <?= $p['published'] ? 'checked' : '' ?>> Show on website</label>
    <label class="full">Add photos (JPG, PNG or WebP, max 5 MB each)<input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></label>
  </div>
  <button type="submit" class="btn">Save project</button>
</form>

<?php if ($images): ?>
  <h2>Project photos</h2>
  <p class="small">The first photo is used as the cover image.</p>
  <div class="gallery">
    <?php foreach ($images as $img): ?>
      <figure>
        <img src="../<?= e($img['path']) ?>" alt="">
        <form method="post" data-confirm="Remove this photo?"><?= csrf_field() ?>
          <input type="hidden" name="action" value="image_delete"><input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
          <button type="submit" class="link danger">Remove</button>
        </form>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($p['id']): ?>
  <form method="post" class="danger-zone" data-confirm="Delete this project and all its photos permanently?"><?= csrf_field() ?>
    <input type="hidden" name="action" value="project_delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
    <button type="submit" class="btn danger">Delete project</button>
  </form>
<?php endif; ?>
