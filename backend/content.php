<?php
/**
 * LTJ Construction – Content CMS
 * Generic, schema-driven content collections (services, FAQs …)
 * stored as JSON rows in ltj_content. The stored JSON matches the shape the
 * website JavaScript already uses (see js/data.js), so the site needs no mapping.
 *
 * To add a new field: add it to the collection's 'fields' list below.
 * Field types:
 *   text | textarea           plain value
 *   bi | bi-textarea          bilingual  → {"en": "...", "ta": "..."}
 *   bi-lines                  bilingual list (one item per line) → {"en": [...], "ta": [...]}
 *   select                    one of 'options'
 *   icon                      Font Awesome class, e.g. fa-house
 *   image                     uploaded image or https:// URL
 *   slug                      lowercase-id used in links
 */
declare(strict_types=1);

const CMS_COLLECTIONS = [
    'services' => [
        'label' => 'Services', 'js' => 'LTJ_SERVICES', 'title' => 'title',
        'fields' => [
            ['id', 'URL id (e.g. villa)', 'slug', true],
            ['title', 'Service name', 'bi', true],
            ['icon', 'Icon (Font Awesome, e.g. fa-house)', 'icon'],
            ['img', 'Image', 'image'],
            ['desc', 'Short description', 'bi-textarea', true],
            ['benefits', 'Benefits (one per line)', 'bi-lines'],
            ['details', 'Service details', 'bi-textarea'],
        ],
    ],
    'process' => [
        'label' => 'Process Steps', 'js' => 'LTJ_PROCESS', 'title' => 'title',
        'fields' => [
            ['icon', 'Icon (Font Awesome)', 'icon'],
            ['title', 'Step name', 'bi', true],
            ['desc', 'Short description', 'bi'],
        ],
    ],
    'testimonials' => [
        'label' => 'Testimonials', 'js' => 'LTJ_TESTIMONIALS', 'title' => 'name',
        'note' => 'Publish only genuine reviews from real customers, with their permission.',
        'fields' => [
            ['name', 'Customer name', 'text', true],
            ['place', 'Location', 'text'],
            ['rating', 'Star rating given by the customer', 'select', false, ['5', '4', '3']],
            ['text', 'Review', 'bi-textarea', true],
        ],
    ],
    'stats' => [
        'label' => 'Key Numbers', 'js' => 'LTJ_STATS', 'title' => 'label',
        'note' => 'Shown in the home hero and About section. Enter only verified figures (e.g. real years in business, real completed projects). The section stays hidden while this list is empty.',
        'fields' => [
            ['value', 'Number (digits only, e.g. 12)', 'text', true],
            ['suffix', 'After the number (e.g. + or %)', 'text'],
            ['label', 'Label (e.g. Years of experience)', 'bi', true],
        ],
    ],
    'clients' => [
        'label' => 'Clients & Partners', 'js' => 'LTJ_CLIENTS', 'title' => 'name',
        'note' => 'Add only clients/partners who agreed to be listed. Shown as a scrolling logo strip on the home page; hidden while empty.',
        'fields' => [
            ['name', 'Name', 'text', true],
            ['logo', 'Logo (transparent PNG/SVG works best)', 'image'],
            ['url', 'Website (optional)', 'text'],
        ],
    ],
    'certifications' => [
        'label' => 'Certifications', 'js' => 'LTJ_CERTS', 'title' => 'name',
        'note' => 'Only certificates/registrations LTJ actually holds. Hidden while empty.',
        'fields' => [
            ['name', 'Certificate / registration', 'bi', true],
            ['issuer', 'Issued by', 'text'],
            ['image', 'Badge image (optional)', 'image'],
        ],
    ],
    'team' => [
        'label' => 'Team', 'js' => 'LTJ_TEAM', 'title' => 'name',
        'note' => 'Real team members only, with their permission. Hidden while empty.',
        'fields' => [
            ['name', 'Name', 'text', true],
            ['role', 'Role', 'bi', true],
            ['photo', 'Photo', 'image'],
            ['bio', 'Short bio', 'bi-textarea'],
        ],
    ],
    'posts' => [
        'label' => 'News & Blog', 'js' => 'LTJ_POSTS', 'title' => 'title',
        'note' => 'The latest 3 published posts appear on the home page. Hidden while empty.',
        'fields' => [
            ['title', 'Title', 'bi', true],
            ['date', 'Date (YYYY-MM-DD)', 'text', true],
            ['img', 'Cover image', 'image'],
            ['excerpt', 'Summary', 'bi-textarea', true],
            ['url', 'Read-more link (optional)', 'text'],
        ],
    ],
    'beforeafter' => [
        'label' => 'Before / After', 'js' => 'LTJ_BEFOREAFTER', 'title' => 'title',
        'note' => 'Photo pairs of real LTJ work (renovations etc). Shown as a drag slider on the home page; hidden while empty.',
        'fields' => [
            ['title', 'Caption', 'bi', true],
            ['before', 'Before photo', 'image', true],
            ['after', 'After photo', 'image', true],
        ],
    ],
];

const CMS_UPLOAD_DIR = LTJ_ROOT . '/uploads/content';
const CMS_UPLOAD_URL = 'uploads/content';

/** Published items of every collection, for the public API. Empty collections are omitted. */
function cms_public(): array
{
    $out = [];
    $rows = db()->query('SELECT collection, data FROM ltj_content WHERE published = 1 ORDER BY collection, sort_order, id')->fetchAll();
    foreach ($rows as $r) {
        if (isset(CMS_COLLECTIONS[$r['collection']])) $out[$r['collection']][] = json_decode($r['data'], true);
    }
    return $out;
}

function cms_items(string $col): array
{
    $st = db()->prepare('SELECT * FROM ltj_content WHERE collection = ? ORDER BY sort_order, id');
    $st->execute([$col]);
    return array_map(fn($r) => $r + ['item' => json_decode($r['data'], true)], $st->fetchAll());
}

function cms_item(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM ltj_content WHERE id = ?');
    $st->execute([$id]);
    $r = $st->fetch();
    return $r ? $r + ['item' => json_decode($r['data'], true)] : null;
}

/** Validate one raw item (from a form or an import) against the collection's fields. */
function cms_clean(string $col, array $raw, ?array $files = null): array
{
    $clean = [];
    foreach (CMS_COLLECTIONS[$col]['fields'] as $f) {
        [$key, $label, $type] = $f;
        $required = $f[3] ?? false;
        $v = $raw[$key] ?? null;
        $str = fn($x, $max = 2000) => mb_substr(trim((string)$x), 0, $max);
        switch ($type) {
            case 'text': case 'textarea':
                $val = $str($v, $type === 'text' ? 200 : 3000); $empty = $val === ''; break;
            case 'slug':
                $val = strtolower(preg_replace('/[^a-z0-9-]+/i', '-', $str($v, 60)));
                $val = trim($val, '-'); $empty = $val === ''; break;
            case 'bi': case 'bi-textarea':
                $max = $type === 'bi' ? 300 : 3000;
                $val = ['en' => $str(is_array($v) ? ($v['en'] ?? '') : $v, $max), 'ta' => $str(is_array($v) ? ($v['ta'] ?? '') : '', $max)];
                if ($val['ta'] === '') $val['ta'] = $val['en'];
                $empty = $val['en'] === ''; break;
            case 'bi-lines':
                $lines = function ($x) use ($str) {
                    $arr = is_array($x) ? $x : preg_split('/\r?\n/', (string)$x);
                    return array_values(array_slice(array_filter(array_map(fn($l) => $str($l, 200), $arr), 'strlen'), 0, 12));
                };
                $val = ['en' => $lines($v['en'] ?? []), 'ta' => $lines($v['ta'] ?? [])];
                if (!$val['ta']) $val['ta'] = $val['en'];
                $empty = !$val['en']; break;
            case 'select':
                $val = in_array($v, $f[4], true) ? $v : ''; $empty = $val === ''; break;
            case 'icon':
                $val = preg_match('/^fa-[a-z0-9-]{1,40}$/', $str($v, 50)) ? $str($v, 50) : 'fa-circle-check'; $empty = false; break;
            case 'image':
                $val = $str($v, 400);
                if ($files && ($up = cms_upload($files[$key] ?? []))) $val = $up;
                if ($val !== '' && !preg_match('#^(https://|uploads/(content|projects)/[\w.-]+$)#', $val)) {
                    throw new RuntimeException("$label must be an uploaded image or an https:// link.");
                }
                $empty = $val === ''; break;
            default:
                $val = null; $empty = true;
        }
        if ($required && $empty) throw new RuntimeException("$label is required.");
        $clean[$key] = $val;
    }
    return $clean;
}

function cms_upload(array $f): ?string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    if ($f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image too large (max 5 MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !getimagesize($f['tmp_name'])) throw new RuntimeException('Only JPG, PNG or WebP images are allowed.');
    if (!is_dir(CMS_UPLOAD_DIR)) mkdir(CMS_UPLOAD_DIR, 0755, true);
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], CMS_UPLOAD_DIR . '/' . $name)) throw new RuntimeException('Could not save the image.');
    return CMS_UPLOAD_URL . '/' . $name;
}

/** Text overrides: only keys that exist in js/i18n.js format, limited length. */
function cms_clean_text_overrides(array $in): array
{
    $out = ['en' => [], 'ta' => []];
    foreach (['en', 'ta'] as $lang) {
        foreach (($in[$lang] ?? []) as $k => $v) {
            if (!is_string($k) || !preg_match('/^[a-z0-9]+(\.[a-zA-Z0-9]+){1,3}$/', $k) || !is_string($v)) continue;
            $v = trim($v);
            if ($v !== '') $out[$lang][$k] = mb_substr($v, 0, 2000);
        }
    }
    return $out;
}

/** Handle CMS form actions. Returns true if the action was handled. */
function cms_handle(string $action): bool
{
    $pdo = db();
    $col = (string)($_POST['collection'] ?? '');
    $needsCol = in_array($action, ['cms_save', 'cms_import', 'cms_clear'], true);
    if ($needsCol && !isset(CMS_COLLECTIONS[$col])) throw new RuntimeException('Unknown content type.');

    switch ($action) {
        case 'cms_save':
            $id = (int)($_POST['id'] ?? 0);
            $data = json_encode(cms_clean($col, $_POST['f'] ?? [], cms_files()), JSON_UNESCAPED_UNICODE);
            $pub = isset($_POST['published']) ? 1 : 0;
            $sort = (int)($_POST['sort_order'] ?? 0);
            if ($id) {
                $pdo->prepare('UPDATE ltj_content SET data = ?, published = ?, sort_order = ? WHERE id = ? AND collection = ?')->execute([$data, $pub, $sort, $id, $col]);
            } else {
                if (!isset($_POST['sort_order']) || $_POST['sort_order'] === '') {
                    $st = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM ltj_content WHERE collection = ?');
                    $st->execute([$col]);
                    $sort = (int)$st->fetchColumn();
                }
                $pdo->prepare('INSERT INTO ltj_content (collection, data, published, sort_order) VALUES (?, ?, ?, ?)')->execute([$col, $data, $pub, $sort]);
            }
            redirect("index.php?view=content&c=$col", 'Saved. The website now shows this content.');

        case 'cms_delete':
            $item = cms_item((int)($_POST['id'] ?? 0));
            if ($item) {
                $pdo->prepare('DELETE FROM ltj_content WHERE id = ?')->execute([$item['id']]);
                redirect('index.php?view=content&c=' . $item['collection'], 'Item deleted.');
            }
            redirect('index.php?view=content');

        case 'cms_import': // copy current website defaults (js/data.js) into the database
            $st = $pdo->prepare('SELECT COUNT(*) FROM ltj_content WHERE collection = ?');
            $st->execute([$col]);
            if ((int)$st->fetchColumn() > 0) throw new RuntimeException('This section already has items. Delete them first to re-import.');
            $items = json_decode((string)($_POST['payload'] ?? ''), true);
            if (!is_array($items) || count($items) > 100) throw new RuntimeException('Nothing to import.');
            $ins = $pdo->prepare('INSERT INTO ltj_content (collection, data, published, sort_order) VALUES (?, ?, 1, ?)');
            foreach (array_values($items) as $i => $raw) {
                if (is_array($raw)) $ins->execute([$col, json_encode(cms_clean($col, $raw), JSON_UNESCAPED_UNICODE), ($i + 1) * 10]);
            }
            redirect("index.php?view=content&c=$col", 'Website content imported. You can now edit each item.');

        case 'cms_clear':
            $pdo->prepare('DELETE FROM ltj_content WHERE collection = ?')->execute([$col]);
            redirect("index.php?view=content&c=$col", 'All items removed. The website shows its built-in default content again.');

        case 'text_save':
            $in = json_decode((string)($_POST['payload'] ?? ''), true);
            if (!is_array($in)) throw new RuntimeException('Nothing to save.');
            setting_set('i18n', cms_clean_text_overrides($in));
            redirect('index.php?view=texts', 'Website text updated.');
    }
    return false;
}

/** Normalise $_FILES['f'][...] (nested form field) into ['field' => single-file array]. */
function cms_files(): array
{
    $out = [];
    if (empty($_FILES['f']['name']) || !is_array($_FILES['f']['name'])) return $out;
    foreach ($_FILES['f']['name'] as $k => $n) {
        $out[$k] = ['name' => $n, 'tmp_name' => $_FILES['f']['tmp_name'][$k], 'error' => $_FILES['f']['error'][$k], 'size' => $_FILES['f']['size'][$k]];
    }
    return $out;
}
