<?php
defined('LTJ_ROOT') || exit;
$st = $pdo->prepare('SELECT * FROM ltj_enquiries WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$r = $st->fetch();
if (!$r) { echo '<p class="empty">Enquiry not found. <a href="?view=enquiries">Back to enquiries</a></p>'; return; }
$types = ['house' => 'Individual House', 'villa' => 'Villa', 'duplex' => 'Duplex House', 'apartment' => 'Apartment', 'commercial' => 'Commercial Building',
          'renovation' => 'Renovation', 'interior' => 'Interior / Exterior Works', 'planning' => 'Architectural Planning', 'other' => 'Other'];
$budgets = ['1' => 'Below ₹25 Lakhs', '2' => '₹25 – 50 Lakhs', '3' => '₹50 Lakhs – 1 Crore', '4' => 'Above ₹1 Crore', '5' => 'Not decided yet'];
$waNum = strlen($r['mobile']) === 10 ? '91' . $r['mobile'] : ltrim($r['mobile'], '+');
$waText = ($r['lang'] === 'ta' ? 'வணக்கம் ' : 'Hello ') . $r['name'] . ($r['lang'] === 'ta'
    ? ', LTJ கட்டுமானத்திலிருந்து அழைக்கிறோம். உங்கள் விசாரணைக்கு நன்றி.'
    : ', this is LTJ Construction. Thank you for your enquiry about ' . ($types[$r['type']] ?? 'construction') . '.');
?>
<p><a href="?view=enquiries"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> All enquiries</a></p>
<div class="detail-grid">
  <section class="card">
    <div class="card-head"><h2><?= e($r['name']) ?></h2><span class="pill <?= e($r['status']) ?>"><?= e(ENQUIRY_STAGES[$r['status']] ?? $r['status']) ?></span></div>
    <dl class="dl">
      <dt>Received</dt><dd><?= e(date('d M Y, h:i A', strtotime($r['created_at']))) ?></dd>
      <dt>Mobile</dt><dd><a href="tel:<?= e($r['mobile']) ?>"><?= e($r['mobile']) ?></a></dd>
      <dt>Email</dt><dd><?= $r['email'] ? '<a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>' : '—' ?></dd>
      <dt>Site location</dt><dd><?= e($r['location']) ?></dd>
      <dt>Construction type</dt><dd><?= e($types[$r['type']] ?? $r['type']) ?></dd>
      <dt>Plot area</dt><dd><?= $r['area'] ? e($r['area']) . ' sq.ft' : '—' ?></dd>
      <dt>Budget</dt><dd><?= e($budgets[$r['budget']] ?? '—') ?></dd>
      <dt>Language</dt><dd><?= $r['lang'] === 'ta' ? 'தமிழ் (Tamil)' : 'English' ?></dd>
      <dt>Message</dt><dd><?= $r['message'] ? nl2br(e($r['message'])) : '—' ?></dd>
    </dl>
    <div class="contact-actions">
      <a href="tel:<?= e($r['mobile']) ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call</a>
      <?php if ($r['email']): ?><a href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Your enquiry – LTJ Construction') ?>"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email</a><?php endif; ?>
    </div>
  </section>

  <section class="card">
    <h2>Follow-up</h2>
    <form method="post" class="form"><?= csrf_field() ?>
      <input type="hidden" name="action" value="enquiry_update"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <label>Stage
        <select name="status"><?php foreach (ENQUIRY_STAGES as $s => $l): ?><option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
      <label style="margin-top:1rem">Internal notes <small>(only visible to admins)</small>
        <textarea name="notes" rows="8" maxlength="5000" placeholder="e.g. Called on 20 Nov – site visit fixed for Saturday 10 AM"><?= e((string)$r['notes']) ?></textarea></label>
      <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save</button>
    </form>
    <?php if ($r['updated_at']): ?><p class="small">Last updated <?= e(date('d M Y, h:i A', strtotime($r['updated_at']))) ?></p><?php endif; ?>
    <form method="post" class="danger-zone" data-confirm="Delete this enquiry permanently?"><?= csrf_field() ?>
      <input type="hidden" name="action" value="enquiry_delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <button type="submit" class="link danger">Delete enquiry</button>
    </form>
  </section>
</div>
