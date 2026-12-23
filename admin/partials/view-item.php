<?php
defined('LTJ_ROOT') || exit;
$c = $_GET['c'] ?? '';
if (!isset(CMS_COLLECTIONS[$c])) { echo '<p>Unknown content type. <a href="?view=content">Back</a></p>'; return; }
$def = CMS_COLLECTIONS[$c];
$row = isset($_GET['id']) ? cms_item((int)$_GET['id']) : null;
if ($row && $row['collection'] !== $c) $row = null;
$d = $row['item'] ?? [];
// Keep what was typed if saving failed
if ($error && ($_POST['action'] ?? '') === 'cms_save') $d = array_merge($d, $_POST['f'] ?? []);
$lines = fn($v) => is_array($v) ? implode("\n", $v) : (string)$v;
?>
<p><a href="?view=content&c=<?= e($c) ?>">← <?= e($def['label']) ?></a></p>
<form method="post" enctype="multipart/form-data" class="card form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="cms_save">
  <input type="hidden" name="collection" value="<?= e($c) ?>">
  <input type="hidden" name="id" value="<?= (int)($row['id'] ?? 0) ?>">
  <div class="grid2">
  <?php foreach ($def['fields'] as $f):
      [$key, $label, $type] = $f; $req = !empty($f[3]); $v = $d[$key] ?? null;
      $star = $req ? ' *' : ''; $r = $req ? 'required' : ''; ?>
    <?php if ($type === 'bi' || $type === 'bi-textarea' || $type === 'bi-lines'):
        $isArea = $type !== 'bi'; ?>
      <label class="<?= $isArea ? 'full' : '' ?>"><?= e($label) ?> – English<?= $star ?>
        <?php if ($isArea): ?><textarea name="f[<?= $key ?>][en]" rows="<?= $type === 'bi-lines' ? 4 : 3 ?>" <?= $r ?>><?= e($type === 'bi-lines' ? $lines($v['en'] ?? '') : ($v['en'] ?? '')) ?></textarea>
        <?php else: ?><input name="f[<?= $key ?>][en]" value="<?= e($v['en'] ?? '') ?>" <?= $r ?>><?php endif; ?>
      </label>
      <label class="<?= $isArea ? 'full' : '' ?>"><?= e($label) ?> – தமிழ்
        <?php if ($isArea): ?><textarea name="f[<?= $key ?>][ta]" rows="<?= $type === 'bi-lines' ? 4 : 3 ?>" lang="ta"><?= e($type === 'bi-lines' ? $lines($v['ta'] ?? '') : ($v['ta'] ?? '')) ?></textarea>
        <?php else: ?><input name="f[<?= $key ?>][ta]" value="<?= e($v['ta'] ?? '') ?>" lang="ta"><?php endif; ?>
        <small>Leave empty to show the English text.</small>
      </label>
    <?php elseif ($type === 'select'): ?>
      <label><?= e($label) ?><?= $star ?>
        <select name="f[<?= $key ?>]" <?= $r ?>><option value="">Select…</option>
          <?php foreach ($f[4] as $o): ?><option value="<?= e($o) ?>" <?= $v === $o ? 'selected' : '' ?>><?= e(ucfirst($o)) ?></option><?php endforeach; ?>
        </select></label>
    <?php elseif ($type === 'image'): ?>
      <label class="full"><?= e($label) ?><?= $star ?>
        <?php if ($v): ?><img class="preview" src="<?= e(str_starts_with((string)$v, 'http') ? $v : '../' . $v) ?>" alt=""><?php endif; ?>
        <input type="file" name="f[<?= $key ?>]" accept="image/jpeg,image/png,image/webp">
        <input name="f[<?= $key ?>]" value="<?= e((string)$v) ?>" placeholder="…or paste an https:// image link">
        <small>Upload a new photo (JPG/PNG/WebP, max 5 MB) to replace the current one.</small></label>
    <?php elseif ($type === 'icon'): ?>
      <label><?= e($label) ?>
        <input name="f[<?= $key ?>]" value="<?= e((string)($v ?? '')) ?>" pattern="fa-[a-z0-9-]+" placeholder="fa-house">
        <small>Browse names at fontawesome.com/icons (free, solid).</small></label>
    <?php elseif ($type === 'textarea'): ?>
      <label class="full"><?= e($label) ?><?= $star ?><textarea name="f[<?= $key ?>]" rows="3" <?= $r ?>><?= e((string)$v) ?></textarea></label>
    <?php else: ?>
      <label><?= e($label) ?><?= $star ?><input name="f[<?= $key ?>]" value="<?= e((string)$v) ?>" <?= $r ?> <?= $type === 'slug' ? 'pattern="[a-zA-Z0-9-]+"' : '' ?>></label>
    <?php endif; ?>
  <?php endforeach; ?>
    <label>Display order<input type="number" name="sort_order" value="<?= e((string)($row['sort_order'] ?? '')) ?>" placeholder="Auto"><small>Lower numbers appear first.</small></label>
    <label class="check"><input type="checkbox" name="published" <?= ($row['published'] ?? 1) ? 'checked' : '' ?>> Show on website</label>
  </div>
  <button type="submit" class="btn">Save</button>
</form>

<?php if ($row): ?>
  <form method="post" class="danger-zone" data-confirm="Delete this item permanently?"><?= csrf_field() ?>
    <input type="hidden" name="action" value="cms_delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <button type="submit" class="btn danger">Delete</button>
  </form>
<?php endif; ?>
