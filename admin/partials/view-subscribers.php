<?php
defined('LTJ_ROOT') || exit;
$subs = $pdo->query('SELECT id, email, lang, created_at FROM ltj_subscribers ORDER BY id DESC LIMIT 500')->fetchAll();
?>
<p class="lead">People who signed up for news in the website footer. Copy the addresses into your email tool to send updates.</p>
<?php if (!$subs): ?>
  <p class="empty">No subscribers yet.</p>
<?php else: ?>
  <p><textarea readonly rows="3" style="width:100%" aria-label="All subscriber emails"><?= e(implode(', ', array_column($subs, 'email'))) ?></textarea></p>
  <div class="table-wrap"><table>
    <thead><tr><th>Email</th><th>Language</th><th>Signed up</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($subs as $s): ?>
      <tr>
        <td><?= e($s['email']) ?></td>
        <td><?= $s['lang'] === 'ta' ? 'தமிழ்' : 'English' ?></td>
        <td><?= e(date('d M Y', strtotime($s['created_at']))) ?></td>
        <td><form method="post" onsubmit="return confirm('Remove this subscriber?')"><?= csrf_field() ?>
          <input type="hidden" name="action" value="subscriber_delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button type="submit" class="action-btn delete" title="Remove">Remove</button></form></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
