<?php
defined('LTJ_ROOT') || exit;
$seo = setting_get('seo') ?? [];
$paths = ['home' => '', 'about' => 'about-us', 'services' => 'services', 'projects' => 'projects', 'calculator' => 'cost-calculator', 'contact' => 'contact'];
?>
<p class="lead">How each page appears in Google search results. Leave empty to keep the built-in title and description.
  Good titles mention your service and "Trichy" (50–60 characters); descriptions should be 120–160 characters.</p>
<form method="post" class="form" id="seo-form">
  <?= csrf_field() ?><input type="hidden" name="action" value="seo_save">
  <?php foreach (SITE_PAGES as $k => $label): $t = $seo[$k]['title'] ?? ''; $d = $seo[$k]['description'] ?? ''; ?>
    <section class="card">
      <h2><?= e($label) ?> <small>/<?= e($paths[$k]) ?></small></h2>
      <div class="grid2">
        <label>Page title <span class="counter" data-for="t-<?= $k ?>" data-max="60"></span>
          <input id="t-<?= $k ?>" name="seo[<?= $k ?>][title]" maxlength="120" value="<?= e($t) ?>" placeholder="Built-in title"></label>
        <label>Meta description <span class="counter" data-for="d-<?= $k ?>" data-max="160"></span>
          <textarea id="d-<?= $k ?>" name="seo[<?= $k ?>][description]" rows="2" maxlength="320" placeholder="Built-in description"><?= e($d) ?></textarea></label>
      </div>
      <div class="serp" aria-hidden="true"><div class="u">www.ltjconstruction.com/<?= e($paths[$k]) ?></div>
        <div class="t" data-preview="t-<?= $k ?>"></div><div class="d" data-preview="d-<?= $k ?>"></div></div>
    </section>
  <?php endforeach; ?>
  <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save SEO settings</button>
</form>
<script>
  document.querySelectorAll('#seo-form [id^="t-"], #seo-form [id^="d-"]').forEach(function (el) {
    var c = document.querySelector('[data-for="' + el.id + '"]'), p = document.querySelector('[data-preview="' + el.id + '"]');
    function upd() {
      var n = el.value.length, max = +c.dataset.max;
      c.textContent = n + ' / ' + max; c.classList.toggle('over', n > max);
      p.textContent = el.value || (el.id[0] === 't' ? '(built-in title)' : '(built-in description)');
    }
    el.addEventListener('input', upd); upd();
  });
</script>
