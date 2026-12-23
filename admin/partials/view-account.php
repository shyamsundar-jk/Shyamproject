<?php
defined('LTJ_ROOT') || exit;
$acct = setting_get('admin_account') ?? [];
?>
<div class="detail-grid">
  <section class="card">
    <h2>Change password</h2>
    <p class="small">The new password is stored securely (hashed) in the database and replaces the password in <code>.env</code>.</p>
    <form method="post" class="form" autocomplete="off"><?= csrf_field() ?>
      <input type="hidden" name="action" value="password_change">
      <input type="text" name="username" value="<?= e((string)$_SESSION['admin']) ?>" autocomplete="username" hidden>
      <label>Current password<input type="password" name="current" autocomplete="current-password" required></label>
      <label style="margin-top:1rem">New password <small>(min. 10 characters, letters and numbers)</small>
        <input type="password" name="new" autocomplete="new-password" minlength="10" required></label>
      <label style="margin-top:1rem">Confirm new password<input type="password" name="confirm" autocomplete="new-password" minlength="10" required></label>
      <button class="btn" type="submit"><i class="fa-solid fa-key" aria-hidden="true"></i> Change password</button>
    </form>
  </section>
  <section class="card">
    <h2>Account</h2>
    <dl class="dl">
      <dt>Username</dt><dd><?= e((string)$_SESSION['admin']) ?></dd>
      <dt>Password source</dt><dd><?= !empty($acct['hash']) ? 'Admin panel (hashed)' : '<code>.env</code> file' ?></dd>
      <?php if (!empty($acct['changed'])): ?><dt>Last changed</dt><dd><?= e(date('d M Y, h:i A', strtotime($acct['changed']))) ?></dd><?php endif; ?>
    </dl>
    <h2>Security</h2>
    <ul class="check-items">
      <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Sessions expire after 2 hours of inactivity</li>
      <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>5 failed sign-ins lock that device for 15 minutes</li>
      <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>All forms protected against cross-site requests</li>
      <li><i class="fa-solid <?= !empty($acct['hash']) ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" aria-hidden="true"></i><?= !empty($acct['hash']) ? 'Password stored as a secure hash' : 'Password is plain text in .env – change it here' ?></li>
    </ul>
    <p class="small">Forgot the password? Delete the <code>admin_account</code> row in the <code>ltj_settings</code> table to fall back to the <code>.env</code> password.</p>
  </section>
</div>
