<?php
defined('LTJ_ROOT') || exit;
$r = setting_get('rates') ?? [];
$v = fn(array $path) => array_reduce($path, fn($o, $k) => is_array($o) && isset($o[$k]) ? $o[$k] : '', $r);
$labels = [
  'quality' => ['basic' => 'Basic', 'standard' => 'Standard', 'premium' => 'Premium'],
  'buildingType' => ['house' => 'Individual House', 'duplex' => 'Duplex House', 'villa' => 'Villa', 'apartment' => 'Apartment', 'commercial' => 'Commercial Building'],
  'location' => ['trichyCity' => 'Trichy City', 'trichyOutskirts' => 'Trichy Outskirts', 'nearbyDistricts' => 'Nearby Districts'],
  'breakdown' => ['structure' => 'Foundation & structure', 'masonry' => 'Brickwork & plastering', 'electricalPlumbing' => 'Electrical & plumbing',
                  'flooring' => 'Flooring & tiling', 'doorsWindows' => 'Doors & windows', 'painting' => 'Painting & finishing', 'labourSupervision' => 'Labour, supervision & misc.'],
];
$floor = $v(['floorPremium']);
?>
<p class="lead">These values drive the public cost calculator. Results are always shown as indicative estimates, never as quotations.
  <?= $r ? '' : '<br><strong>Showing website defaults – save to store them.</strong>' ?></p>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="rates_save">

  <h2>Base rate per sq.ft (₹) by construction quality</h2>
  <div class="grid3">
  <?php foreach ($labels['quality'] as $k => $l): ?>
    <label><?= $l ?><input type="number" name="r[quality][<?= $k ?>]" min="100" max="50000" step="1" required value="<?= e((string)$v(['quality', $k])) ?>" data-default="rates.quality.<?= $k ?>"></label>
  <?php endforeach; ?>
  </div>

  <h2>Building type multiplier <small>(1 = no change, 1.10 = +10%)</small></h2>
  <div class="grid3">
  <?php foreach ($labels['buildingType'] as $k => $l): ?>
    <label><?= $l ?><input type="number" name="r[buildingType][<?= $k ?>]" min="0.5" max="3" step="0.01" required value="<?= e((string)$v(['buildingType', $k])) ?>" data-default="rates.buildingType.<?= $k ?>"></label>
  <?php endforeach; ?>
  </div>

  <h2>Location multiplier</h2>
  <div class="grid3">
  <?php foreach ($labels['location'] as $k => $l): ?>
    <label><?= $l ?><input type="number" name="r[location][<?= $k ?>]" min="0.5" max="3" step="0.01" required value="<?= e((string)$v(['location', $k])) ?>" data-default="rates.location.<?= $k ?>"></label>
  <?php endforeach; ?>
  </div>

  <h2>Extra per additional floor (%)</h2>
  <div class="grid3">
    <label>Floor premium<input type="number" name="r[floorPremium]" min="0" max="50" step="0.1" required value="<?= $floor === '' ? '' : e((string)($floor * 100)) ?>" data-default="rates.floorPremium" data-scale="100"></label>
  </div>

  <h2>Indicative cost breakdown (%) <small>– must total 100</small></h2>
  <div class="grid3">
  <?php foreach ($labels['breakdown'] as $k => $l): ?>
    <label><?= $l ?><input type="number" name="r[breakdown][<?= $k ?>]" min="0" max="100" step="1" required value="<?= e((string)$v(['breakdown', $k])) ?>" data-default="rates.breakdown.<?= $k ?>"></label>
  <?php endforeach; ?>
  </div>

  <button type="submit" class="btn">Save rates</button>
</form>
