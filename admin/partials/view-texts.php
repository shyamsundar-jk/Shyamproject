<?php
defined('LTJ_ROOT') || exit;
$overrides = setting_get('i18n') ?? ['en' => [], 'ta' => []];
$groups = ['nav' => 'Menu', 'btn' => 'Buttons', 'hero' => 'Home – hero', 'intro' => 'Home – introduction', 'services' => 'Home – services',
  'why' => 'Why choose us', 'projects' => 'Home – projects', 'process' => 'Process', 'quality' => 'Quality', 'testi' => 'Testimonials', 'faq' => 'FAQ',
  'cta' => 'Call to action', 'contact' => 'Contact', 'form' => 'Enquiry form', 'val' => 'Form validation', 'footer' => 'Footer',
  'about' => 'About page', 'svc' => 'Services page', 'proj' => 'Projects page', 'filter' => 'Project filters', 'status' => 'Project status',
  'calc' => 'Cost calculator', 'ct' => 'Contact page'];
?>
<p class="lead">Edit any heading, paragraph or button on the website. Changed text is highlighted; clear a box to restore the original.
  Fill in the About page placeholders (company history, founder, experience) under <strong>About page</strong>.</p>
<form method="post" id="text-form" class="card form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="text_save">
  <input type="hidden" name="payload" id="text-payload">
  <div class="text-tools">
    <label class="grow">Search<input type="search" id="text-search" placeholder="Type a word, e.g. consultation or ஆலோசனை"></label>
    <label>Section<select id="text-group"><option value="">All sections</option>
      <?php foreach ($groups as $k => $l): ?><option value="<?= $k ?>"><?= e($l) ?></option><?php endforeach; ?></select></label>
    <label class="check"><input type="checkbox" id="text-changed"> Only changed</label>
  </div>
  <div class="table-wrap flat">
    <table class="text-table"><thead><tr><th>Where</th><th>English</th><th>தமிழ்</th></tr></thead><tbody id="text-rows"></tbody></table>
  </div>
  <button type="submit" class="btn">Save all text</button>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var base = window.LTJ_I18N, ov = <?= json_encode($overrides, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  var groups = <?= json_encode($groups) ?>;
  var tbody = document.getElementById('text-rows');
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  Object.keys(base.en).forEach(function (key) {
    var g = key.split('.')[0];
    var cell = function (lang) {
      var def = base[lang][key] || '', cur = (ov[lang] || {})[key] || def, long = def.length > 70;
      var attrs = 'data-lang="' + lang + '" data-key="' + key + '" data-default="' + esc(def) + '"' + (lang === 'ta' ? ' lang="ta"' : '');
      return '<td>' + (long ? '<textarea rows="3" ' + attrs + '>' + esc(cur) + '</textarea>' : '<input ' + attrs + ' value="' + esc(cur) + '">') + '</td>';
    };
    var tr = document.createElement('tr');
    tr.dataset.group = g;
    tr.innerHTML = '<td><small>' + esc(groups[g] || g) + '</small><br><code>' + esc(key) + '</code></td>' + cell('en') + cell('ta');
    tbody.appendChild(tr);
  });
  var fields = tbody.querySelectorAll('[data-key]');
  function mark(el) { el.classList.toggle('changed', el.value.trim() !== '' && el.value !== el.dataset.default); }
  fields.forEach(function (el) {
    mark(el);
    el.addEventListener('input', function () { mark(el); });
    el.addEventListener('blur', function () { if (el.value.trim() === '') { el.value = el.dataset.default; mark(el); } });
  });
  function filter() {
    var q = document.getElementById('text-search').value.toLowerCase(), g = document.getElementById('text-group').value,
        onlyChanged = document.getElementById('text-changed').checked;
    tbody.querySelectorAll('tr').forEach(function (tr) {
      var text = Array.prototype.map.call(tr.querySelectorAll('[data-key]'), function (el) { return el.value; }).join(' ').toLowerCase() + tr.textContent.toLowerCase();
      tr.hidden = (g && tr.dataset.group !== g) || (q && text.indexOf(q) === -1) || (onlyChanged && !tr.querySelector('.changed'));
    });
  }
  ['text-search', 'text-group', 'text-changed'].forEach(function (id) { document.getElementById(id).addEventListener('input', filter); });
  document.getElementById('text-form').addEventListener('submit', function () {
    var out = { en: {}, ta: {} };
    fields.forEach(function (el) { if (el.classList.contains('changed')) out[el.dataset.lang][el.dataset.key] = el.value; });
    document.getElementById('text-payload').value = JSON.stringify(out);
  });
});
</script>
