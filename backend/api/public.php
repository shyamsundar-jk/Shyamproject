<?php
/**
 * GET backend/api/public.php
 * Public, read-only data managed in the Admin panel:
 * company details, calculator rates and published projects.
 * Anything not set in Admin falls back to js/config.js / js/data.js on the site.
 */
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../content.php';

try {
    $out = [
        'company' => setting_get('company'),
        'rates'   => setting_get('rates'),
        'projects' => [],
        'content' => cms_public(),
        'i18n'    => setting_get('i18n'),
        'images'  => setting_get('images'),
        'seo'     => setting_get('seo'),
    ];

    $rows = db()->query('SELECT * FROM ltj_projects WHERE published = 1 ORDER BY sort_order, id DESC')->fetchAll();
    if ($rows) {
        $imgs = [];
        foreach (db()->query('SELECT project_id, path FROM ltj_project_images ORDER BY sort_order, id') as $r) {
            $imgs[$r['project_id']][] = $r['path'];
        }
        foreach ($rows as $p) {
            $out['projects'][] = [
                'id' => (int)$p['id'], 'sample' => false,
                'status' => $p['status'], 'category' => $p['category'],
                'floors' => (int)$p['floors'], 'area' => (string)$p['area'], 'year' => $p['year'] ? (int)$p['year'] : null,
                'name' => ['en' => $p['name_en'], 'ta' => $p['name_ta'] ?: $p['name_en']],
                'location' => ['en' => $p['location_en'], 'ta' => $p['location_ta'] ?: $p['location_en']],
                'type' => ['en' => $p['type_en'], 'ta' => $p['type_ta'] ?: $p['type_en']],
                'desc' => ['en' => (string)$p['desc_en'], 'ta' => $p['desc_ta'] ?: (string)$p['desc_en']],
                'images' => $imgs[$p['id']] ?? [],
            ];
        }
    }
    header('Cache-Control: public, max-age=60');
    json_out(array_filter($out, fn($v) => $v !== null));
} catch (Throwable $e) {
    error_log('[LTJ public] ' . $e->getMessage());
    json_out(['error' => 'unavailable'], 503);
}
