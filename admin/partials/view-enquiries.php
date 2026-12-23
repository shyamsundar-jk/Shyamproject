<?php
defined('LTJ_ROOT') || exit;
$filter = array_key_exists($_GET['status'] ?? '', ENQUIRY_STAGES) ? $_GET['status'] : '';
$search = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 80);
$where = []; $args = [];
if ($filter) { $where[] = 'status = ?'; $args[] = $filter; }
if ($search !== '') {
    $where[] = '(name LIKE ? OR mobile LIKE ? OR email LIKE ? OR location LIKE ? OR message LIKE ?)';
    $like = '%' . addcslashes($search, '%_\\') . '%';
    array_push($args, $like, $like, $like, $like, $like);
}
$st = $pdo->prepare('SELECT * FROM ltj_enquiries' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC LIMIT 500');
$st->execute($args);
$rows = $st->fetchAll();
$counts = $pdo->query('SELECT status, COUNT(*) FROM ltj_enquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$types = ['house' => 'Individual House', 'villa' => 'Villa', 'duplex' => 'Duplex', 'apartment' => 'Apartment', 'commercial' => 'Commercial',
          'renovation' => 'Renovation', 'interior' => 'Interior/Exterior', 'planning' => 'Architectural Planning', 'other' => 'Other'];
?>
<div class="tabs">
  <a href="?view=enquiries" <?= $filter === '' ? 'aria-current="page"' : '' ?>>All (<?= array_sum($counts) ?>)</a>
  <?php foreach (ENQUIRY_STAGES as $k => $l): ?>
    <a href="?view=enquiries&status=<?= $k ?>" <?= $filter === $k ? 'aria-current="page"' : '' ?>><?= e($l) ?> (<?= (int)($counts[$k] ?? 0) ?>)</a>
  <?php endforeach; ?>
</div>

<form class="toolbar" method="get">
  <input type="hidden" name="view" value="enquiries">
  <?php if ($filter): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
  <label class="sr-only" for="q">Search enquiries</label>
  <input type="search" id="q" name="q" value="<?= e($search) ?>" placeholder="Search name, mobile, place, message…">
  <button class="btn ghost sm" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search</button>
  <?php if ($search !== ''): ?><a href="?view=enquiries<?= $filter ? '&status=' . e($filter) : '' ?>">Clear</a><?php endif; ?>
  <span class="spacer"></span>
  <a class="btn gold sm" href="index.php?export=enquiries"><i class="fa-solid fa-file-csv" aria-hidden="true"></i> Export CSV</a>
</form>

<?php if (!$rows): ?>
  <div class="empty"><i class="fa-solid fa-inbox big" aria-hidden="true"></i>
    <?= $search !== '' || $filter ? 'No enquiries match this filter.' : 'No enquiries yet. Enquiries submitted from the website contact form will appear here.' ?></div>
<?php else: ?>
<div class="table-wrap">
<table>
  <thead><tr><th>Date</th><th>Customer</th><th>Requirement</th><th>Message</th><th>Stage</th><th style="text-align:center;width:110px;">ACTIONS</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="st-<?= e($r['status']) ?>">
      <td class="nowrap"><?= e(date('d M Y', strtotime($r['created_at']))) ?><br><small><?= e(date('h:i A', strtotime($r['created_at']))) ?></small></td>
      <td><a href="?view=enquiry&id=<?= (int)$r['id'] ?>"><strong><?= e($r['name']) ?></strong></a><br>
        <a href="tel:<?= e($r['mobile']) ?>"><?= e($r['mobile']) ?></a>
        <?php if ($r['notes']): ?><br><small><i class="fa-regular fa-note-sticky" aria-hidden="true"></i> Has notes</small><?php endif; ?></td>
      <td><?= e($types[$r['type']] ?? $r['type']) ?><br><small><?= e($r['location']) ?><?= $r['area'] ? ' · ' . e($r['area']) . ' sq.ft' : '' ?></small></td>
      <td class="msg"><?= e(mb_strimwidth((string)$r['message'], 0, 140, '…')) ?></td>
      <td>
        <form method="post" class="inline"><?= csrf_field() ?>
          <input type="hidden" name="action" value="enquiry_status"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <label class="sr-only" for="st<?= (int)$r['id'] ?>">Stage</label>
          <select class="status-select" id="st<?= (int)$r['id'] ?>" name="status" onchange="this.form.submit()">
            <?php foreach (ENQUIRY_STAGES as $s => $l): ?><option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
          </select>
          <noscript><button type="submit">Save</button></noscript>
        </form>
      </td>
      <td class="nowrap" style="text-align:center;">
        <div class="actions-cell" style="justify-content:center;">
          <!-- VIEW / EDIT NOTES BUTTON -->
          <a class="action-btn edit" href="?view=enquiry&id=<?= (int)$r['id'] ?>" title="View & Edit Notes">
            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
          </a>
          <!-- DELETE BUTTON -->
          <form method="post" data-confirm="Are you sure you want to permanently delete enquiry from '<?= e(addslashes($r['name'])) ?>'?" style="display:inline;margin:0;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="enquiry_delete">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button type="submit" class="action-btn delete" title="Delete Enquiry">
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
