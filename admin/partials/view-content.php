<?php
defined('LTJ_ROOT') || exit;
$c = $_GET['c'] ?? '';
$tx = fn($v) => is_array($v) ? (string)($v['en'] ?? '') : (string)$v;

if (!isset(CMS_COLLECTIONS[$c])):
    $counts = $pdo->query('SELECT collection, COUNT(*) FROM ltj_content GROUP BY collection')->fetchAll(PDO::FETCH_KEY_PAIR);
?>
  <p class="lead">Edit the content shown on the website. Each section uses the website's built-in content until you import or add items here.</p>
  <div class="tiles">
    <?php foreach (CMS_COLLECTIONS as $key => $def): $n = (int)($counts[$key] ?? 0); ?>
      <a class="tile card" href="?view=content&c=<?= $key ?>">
        <strong><?= e($def['label']) ?></strong>
        <span><?= $n ? "$n item" . ($n > 1 ? 's' : '') . ' – managed here' : (in_array($key, ['services', 'process'], true) ? 'Using built-in website content' : 'Empty – hidden on the website') ?></span>
      </a>
    <?php endforeach; ?>
    <a class="tile card" href="?view=projects"><strong>Projects</strong><span>Portfolio with photos</span></a>
    <a class="tile card" href="?view=texts"><strong>Website Text</strong><span>Headings, buttons, About page, footer… (English &amp; தமிழ்)</span></a>
  </div>
<?php return; endif;

$def = CMS_COLLECTIONS[$c];
$items = cms_items($c);
?>
<p><a href="?view=content">← All content</a></p>
<?php if (!empty($def['note'])): ?><p class="alert warning"><?= e($def['note']) ?></p><?php endif; ?>

<?php if (!$items): ?>
  <div class="empty">
    <p><?= in_array($c, ['services', 'process'], true) ? 'The website is currently showing its built-in ' . e(strtolower($def['label'])) . '.' : 'Nothing added yet – this section is hidden on the website until you add items.' ?></p>
    <?php if (in_array($c, ['services', 'process'], true)): ?>
    <form method="post" id="import-form"><?= csrf_field() ?>
      <input type="hidden" name="action" value="cms_import"><input type="hidden" name="collection" value="<?= e($c) ?>">
      <input type="hidden" name="payload" id="import-payload">
      <button type="submit" class="btn">Import current website <?= e(strtolower($def['label'])) ?> to edit them</button>
    </form>
    <p class="small">or start fresh:</p>
    <?php endif; ?>
    <a class="btn" href="?view=item&c=<?= e($c) ?>">+ Add item</a>
  </div>
  <script>
    // Convert built-in js/data.js content into the CMS format for import.
    document.getElementById('import-form')?.addEventListener('submit', function (e) {
      var data = window[<?= json_encode($def['js']) ?>] || [];
      if (<?= json_encode($c) ?> === 'process') {
        data = data.map(function (s) { return { icon: s[0], title: { en: s[1], ta: s[2] }, desc: { en: s[3], ta: s[4] } }; });
      }
      if (!data.length) { e.preventDefault(); alert('No built-in content found.'); return; }
      document.getElementById('import-payload').value = JSON.stringify(data);
    });
  </script>
<?php else: ?>
  <div class="card-head">
    <div>
      <p class="lead" style="margin:0;">Manage <?= e(strtolower($def['label'])) ?> displayed on the website. Use Edit or Delete to update live website records.</p>
    </div>
    <a class="btn gold sm" href="?view=item&c=<?= e($c) ?>"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add New <?= e(rtrim($def['label'], 's')) ?></a>
  </div>
  <div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th style="width:70px;">Order</th>
        <th style="width:70px;">Visual</th>
        <th><?= e($def['label']) ?></th>
        <th>Status</th>
        <th style="text-align:center;width:110px;">ACTIONS</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $it): $d = $it['item']; ?>
      <tr>
        <td><?= (int)$it['sort_order'] ?></td>
        <td>
          <?php if (!empty($d['img'])): ?>
            <img class="thumb" src="<?= e(str_starts_with($d['img'], 'http') ? $d['img'] : '../' . $d['img']) ?>" alt="">
          <?php elseif (!empty($d['icon'])): ?>
            <div class="thumb" style="display:grid;place-items:center;background:var(--gold-100);color:var(--gold-600);font-size:1.2rem;"><i class="fa-solid <?= e($d['icon']) ?>"></i></div>
          <?php else: ?>
            <div class="thumb" style="display:grid;place-items:center;color:#94a3b8;"><i class="fa-solid fa-circle-info"></i></div>
          <?php endif; ?>
        </td>
        <td>
          <strong><?= e($tx($d[$def['title']] ?? '')) ?></strong>
          <?php if (is_array($d[$def['title']] ?? null) && !empty($d[$def['title']]['ta'])): ?>
            <br><small lang="ta" style="color:var(--gold-600);"><?= e($d[$def['title']]['ta']) ?></small>
          <?php endif; ?>
          <?php if (!empty($d['desc']) && is_array($d['desc'])): ?>
            <br><small style="color:var(--muted);"><?= e(mb_strimwidth((string)$d['desc']['en'], 0, 90, '…')) ?></small>
          <?php endif; ?>
        </td>
        <td><?= $it['published'] ? '<span style="color:var(--ok);font-weight:600;"><i class="fa-solid fa-circle-check"></i> Live</span>' : '<span style="color:var(--muted);"><i class="fa-solid fa-eye-slash"></i> Hidden</span>' ?></td>
        <td class="nowrap" style="text-align:center;">
          <div class="actions-cell" style="justify-content:center;">
            <!-- EDIT BUTTON -->
            <a class="action-btn edit" href="?view=item&c=<?= e($c) ?>&id=<?= (int)$it['id'] ?>" title="Edit">
              <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
            </a>
            <!-- DELETE BUTTON -->
            <form method="post" data-confirm="Are you sure you want to permanently delete this <?= e(rtrim(strtolower($def['label']), 's')) ?>?" style="display:inline;margin:0;">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="cms_delete">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button type="submit" class="action-btn delete" title="Delete">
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
  <form method="post" class="danger-zone" data-confirm="Remove ALL <?= e(strtolower($def['label'])) ?>? The website will go back to its built-in content."><?= csrf_field() ?>
    <input type="hidden" name="action" value="cms_clear"><input type="hidden" name="collection" value="<?= e($c) ?>">
    <button type="submit" class="link danger">Remove all and revert to built-in content</button>
  </form>
<?php endif; ?>
