<?php
defined('LTJ_ROOT') || exit;

$search = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 80);
$catFilter = $_GET['cat'] ?? '';

$where = [];
$args = [];

if ($search !== '') {
    $where[] = '(name_en LIKE ? OR name_ta LIKE ? OR location_en LIKE ? OR location_ta LIKE ?)';
    $like = '%' . addcslashes($search, '%_\\') . '%';
    array_push($args, $like, $like, $like, $like);
}

if ($catFilter !== '' && in_array($catFilter, ['residential', 'commercial', 'villa', 'renovation'], true)) {
    $where[] = 'category = ?';
    $args[] = $catFilter;
}

$sql = 'SELECT p.*,
        (SELECT COUNT(*) FROM ltj_project_images i WHERE i.project_id = p.id) AS img_count,
        (SELECT path FROM ltj_project_images i WHERE i.project_id = p.id ORDER BY sort_order, id LIMIT 1) AS cover
        FROM ltj_projects p' .
        ($where ? ' WHERE ' . implode(' AND ', $where) : '') .
        ' ORDER BY sort_order, id DESC';

$st = $pdo->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();
?>

<div class="card-head">
  <div>
    <p class="lead" style="margin:0;">Manage construction projects shown on the website portfolio. Add photos, floor details, and completion status.</p>
  </div>
  <a class="btn gold sm" href="?view=project" style="white-space:nowrap;"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add New Project</a>
</div>

<form class="toolbar" method="get">
  <input type="hidden" name="view" value="projects">
  <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search projects by name, location…" style="max-width:320px;">
  <select name="cat" onchange="this.form.submit()">
    <option value="">All Categories</option>
    <option value="residential" <?= $catFilter === 'residential' ? 'selected' : '' ?>>Residential</option>
    <option value="commercial" <?= $catFilter === 'commercial' ? 'selected' : '' ?>>Commercial</option>
    <option value="villa" <?= $catFilter === 'villa' ? 'selected' : '' ?>>Villa</option>
    <option value="renovation" <?= $catFilter === 'renovation' ? 'selected' : '' ?>>Renovation</option>
  </select>
  <button class="btn ghost sm" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search</button>
  <?php if ($search !== '' || $catFilter !== ''): ?>
    <a href="?view=projects" class="btn ghost sm">Clear Filter</a>
  <?php endif; ?>
</form>

<?php if (!$rows): ?>
  <div class="empty">
    <i class="fa-solid fa-building big" aria-hidden="true"></i>
    <p><?= $search !== '' || $catFilter !== '' ? 'No projects match your filter.' : 'No projects added yet. The public website currently displays sample portfolio items.' ?></p>
    <a class="btn gold sm" href="?view=project">+ Add First Project</a>
  </div>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead>
    <tr>
      <th style="width:70px;">Cover</th>
      <th>Project Details</th>
      <th>Category</th>
      <th>Status</th>
      <th>Area / Floors</th>
      <th>Images</th>
      <th>Visible</th>
      <th style="text-align:center;width:110px;">ACTIONS</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $p): ?>
    <tr>
      <td>
        <?php if (!empty($p['cover'])): ?>
          <img class="thumb" src="../<?= e($p['cover']) ?>" alt="">
        <?php else: ?>
          <div class="thumb" style="display:grid;place-items:center;color:#94a3b8;"><i class="fa-solid fa-image"></i></div>
        <?php endif; ?>
      </td>
      <td>
        <strong><?= e($p['name_en']) ?></strong>
        <?php if (!empty($p['name_ta'])): ?><br><small lang="ta" style="color:var(--gold-600);"><?= e($p['name_ta']) ?></small><?php endif; ?>
        <br><small><?= e($p['location_en']) ?> · <?= e($p['type_en']) ?></small>
      </td>
      <td><span class="pill"><?= e(ucfirst($p['category'])) ?></span></td>
      <td><span class="pill <?= e($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
      <td><?= e($p['area'] ?: '-') ?><br><small><?= (int)$p['floors'] ?> floor(s)</small></td>
      <td><strong><?= (int)$p['img_count'] ?></strong> <small>photos</small></td>
      <td><?= $p['published'] ? '<span style="color:var(--ok);font-weight:600;"><i class="fa-solid fa-circle-check"></i> Yes</span>' : '<span style="color:var(--muted);"><i class="fa-solid fa-eye-slash"></i> Hidden</span>' ?></td>
      <td class="nowrap" style="text-align:center;">
        <div class="actions-cell" style="justify-content:center;">
          <!-- EDIT BUTTON -->
          <a class="action-btn edit" href="?view=project&id=<?= (int)$p['id'] ?>" title="Edit Project">
            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
          </a>
          <!-- DELETE BUTTON -->
          <form method="post" data-confirm="Are you sure you want to permanently delete project '<?= e(addslashes($p['name_en'])) ?>' and all its images?" style="display:inline;margin:0;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="project_delete">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="action-btn delete" title="Delete Project">
              <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
            </button>
          </form>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
