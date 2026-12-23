<?php
/**
 * LTJ Construction – Admin panel
 * Server-side session login. Manage enquiries, projects (with images),
 * calculator rates and company information.
 */
declare(strict_types=1);
require __DIR__ . '/../backend/auth.php';
require __DIR__ . '/../backend/content.php';

admin_session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

$view = $_GET['view'] ?? 'dashboard';
if (in_array($view, ['services', 'process'], true)) {
    $_GET['c'] = $view;
    $view = 'content';
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$error = null;

function redirect(string $to, ?string $msg = null): never
{
    if ($msg) $_SESSION['flash'] = $msg;
    header('Location: ' . $to);
    exit;
}

/* ---------- Login / logout ---------- */
if (($_POST['action'] ?? '') === 'login') {
    csrf_check();
    try {
        if (admin_login((string)($_POST['username'] ?? ''), (string)($_POST['password'] ?? ''))) redirect('index.php');
        $error = 'Invalid username or password, or too many attempts. Please wait and try again.';
    } catch (Throwable $e) {
        error_log('[LTJ admin] ' . $e->getMessage());
        $error = 'Database connection failed. Check that MySQL is running and the DB settings in .env are correct.';
    }
}
if (($_POST['action'] ?? '') === 'logout' && admin_logged_in()) {
    csrf_check();
    $_SESSION = [];
    session_destroy();
    redirect('index.php');
}

if (!admin_logged_in()) {
    $title = 'Admin Login';
    require __DIR__ . '/partials/login.php';
    exit;
}

/* ---------- Authenticated actions ---------- */
const ENQUIRY_STAGES = ['new' => 'New', 'contacted' => 'Contacted', 'site_visit' => 'Site visit', 'quotation' => 'Quotation sent',
                        'won' => 'Won', 'lost' => 'Lost', 'closed' => 'Closed'];
const SITE_PAGES = ['home' => 'Home', 'about' => 'About Us', 'services' => 'Services', 'projects' => 'Projects',
                    'contact' => 'Contact'];

/* CSV export of enquiries (before any HTML output) */
if (($_GET['export'] ?? '') === 'enquiries') {
    $rows = db()->query('SELECT id, created_at, name, mobile, email, location, type, area, budget, status, message, notes FROM ltj_enquiries ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="ltj-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Tamil correctly
    fputcsv($out, ['ID', 'Date', 'Name', 'Mobile', 'Email', 'Location', 'Type', 'Area (sq.ft)', 'Budget', 'Status', 'Message', 'Notes']);
    foreach ($rows as $r) {
        // prevent spreadsheet formula injection
        fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, $r));
    }
    exit;
}

const UPLOAD_DIR = LTJ_ROOT . '/uploads/projects';
const UPLOAD_URL = 'uploads/projects';

function save_upload(array $f): ?string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    if ($f['size'] > 5 * 1024 * 1024) throw new RuntimeException('Image too large (max 5 MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !getimagesize($f['tmp_name'])) throw new RuntimeException('Only JPG, PNG or WebP images are allowed.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $name)) throw new RuntimeException('Could not save the image.');
    return UPLOAD_URL . '/' . $name;
}

/** One file from a keyed upload field, e.g. upload[home]. */
function files_list_single(string $field, string $key): ?array
{
    if (!isset($_FILES[$field]['name'][$key])) return null;
    return ['name' => $_FILES[$field]['name'][$key], 'tmp_name' => $_FILES[$field]['tmp_name'][$key],
            'error' => $_FILES[$field]['error'][$key], 'size' => $_FILES[$field]['size'][$key]];
}

/** Normalise $_FILES['images'] (multiple) into a list of single-file arrays. */
function files_list(string $field): array
{
    $out = [];
    if (empty($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) return $out;
    foreach ($_FILES[$field]['name'] as $i => $n) {
        $out[] = ['name' => $n, 'tmp_name' => $_FILES[$field]['tmp_name'][$i], 'error' => $_FILES[$field]['error'][$i], 'size' => $_FILES[$field]['size'][$i]];
    }
    return $out;
}

try {
    $pdo = db();
    $action = $_POST['action'] ?? '';
    if ($action !== '') csrf_check();

    if (str_starts_with($action, 'cms_') || $action === 'text_save') cms_handle($action);

    switch ($action) {
        case 'enquiry_status':
            $status = array_key_exists($_POST['status'] ?? '', ENQUIRY_STAGES) ? $_POST['status'] : 'new';
            $pdo->prepare('UPDATE ltj_enquiries SET status = ? WHERE id = ?')->execute([$status, (int)$_POST['id']]);
            redirect(($_POST['back'] ?? '') === 'detail' ? 'index.php?view=enquiry&id=' . (int)$_POST['id'] : 'index.php?view=enquiries', 'Enquiry status updated.');

        case 'enquiry_update':
            $status = array_key_exists($_POST['status'] ?? '', ENQUIRY_STAGES) ? $_POST['status'] : 'new';
            $notes = mb_substr(trim((string)($_POST['notes'] ?? '')), 0, 5000);
            $pdo->prepare('UPDATE ltj_enquiries SET status = ?, notes = ? WHERE id = ?')->execute([$status, $notes ?: null, (int)$_POST['id']]);
            redirect('index.php?view=enquiry&id=' . (int)$_POST['id'], 'Enquiry updated.');

        case 'media_upload':
            $n = 0;
            foreach (files_list('files') as $file) { if (cms_upload($file)) $n++; }
            redirect('index.php?view=media', $n ? "$n image(s) uploaded." : 'No image selected.');

        case 'media_delete':
            $name = basename((string)($_POST['file'] ?? ''));
            $dir = ($_POST['dir'] ?? '') === 'projects' ? 'projects' : 'content';
            $path = LTJ_ROOT . "/uploads/$dir/$name";
            if (preg_match('/^[\w.-]+\.(jpe?g|png|webp)$/i', $name) && is_file($path)) {
                unlink($path);
                $pdo->prepare('DELETE FROM ltj_project_images WHERE path = ?')->execute(["uploads/$dir/$name"]);
            }
            redirect('index.php?view=media', 'Image deleted.');

        case 'appearance_save':
            $imgs = [];
            foreach (array_keys(SITE_PAGES) as $k) {
                $v = trim((string)($_POST['img'][$k] ?? ''));
                $files = files_list_single('upload', $k);
                if ($files && ($up = cms_upload($files))) $v = $up;
                if ($v !== '' && !preg_match('#^(https://|uploads/(content|projects)/[\w.-]+$)#', $v)) throw new RuntimeException('Images must be uploaded or https:// links.');
                if ($v !== '') $imgs[$k] = mb_substr($v, 0, 400);
            }
            setting_set('images', $imgs);
            redirect('index.php?view=appearance', 'Page images updated.');

        case 'seo_save':
            $seo = [];
            foreach (array_keys(SITE_PAGES) as $k) {
                $t = mb_substr(trim((string)($_POST['seo'][$k]['title'] ?? '')), 0, 120);
                $d = mb_substr(trim((string)($_POST['seo'][$k]['description'] ?? '')), 0, 320);
                if ($t !== '' || $d !== '') $seo[$k] = ['title' => $t, 'description' => $d];
            }
            setting_set('seo', $seo);
            redirect('index.php?view=seo', 'SEO settings saved.');

        case 'password_change':
            admin_change_password((string)($_POST['current'] ?? ''), (string)($_POST['new'] ?? ''), (string)($_POST['confirm'] ?? ''));
            redirect('index.php?view=account', 'Password changed. Use the new password next time you sign in.');

        case 'subscriber_delete':
            $pdo->prepare('DELETE FROM ltj_subscribers WHERE id = ?')->execute([(int)$_POST['id']]);
            redirect('index.php?view=subscribers', 'Subscriber removed.');

        case 'enquiry_delete':
            $pdo->prepare('DELETE FROM ltj_enquiries WHERE id = ?')->execute([(int)$_POST['id']]);
            redirect('index.php?view=enquiries', 'Enquiry deleted.');

        case 'project_save':
            $id = (int)($_POST['id'] ?? 0);
            $f = fn($k, $max = 200) => mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max);
            $cat = in_array($_POST['category'] ?? '', ['residential', 'commercial', 'villa', 'renovation'], true) ? $_POST['category'] : 'residential';
            $status = ($_POST['status'] ?? '') === 'completed' ? 'completed' : 'ongoing';
            if ($f('name_en') === '' || $f('location_en') === '' || $f('type_en') === '') throw new RuntimeException('Name, location and type (English) are required.');
            $vals = [$f('name_en', 150), $f('name_ta'), $f('location_en', 120), $f('location_ta', 160), $f('type_en', 80), $f('type_ta', 120),
                     $cat, $status, $f('area', 40), max(1, min(99, (int)($_POST['floors'] ?? 1))), $f('desc_en', 3000), $f('desc_ta', 4000),
                     isset($_POST['published']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0)];
            $yr = (int)($_POST['year'] ?? 0); $vals[] = ($yr >= 1980 && $yr <= 2100) ? $yr : null;
            if ($id) {
                $pdo->prepare('UPDATE ltj_projects SET name_en=?, name_ta=?, location_en=?, location_ta=?, type_en=?, type_ta=?, category=?, status=?, area=?, floors=?, desc_en=?, desc_ta=?, published=?, sort_order=?, year=? WHERE id=?')
                    ->execute([...$vals, $id]);
            } else {
                $pdo->prepare('INSERT INTO ltj_projects (name_en, name_ta, location_en, location_ta, type_en, type_ta, category, status, area, floors, desc_en, desc_ta, published, sort_order, year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute($vals);
                $id = (int)$pdo->lastInsertId();
            }
            foreach (files_list('images') as $file) {
                if ($path = save_upload($file)) {
                    $pdo->prepare('INSERT INTO ltj_project_images (project_id, path) VALUES (?, ?)')->execute([$id, $path]);
                }
            }
            redirect('index.php?view=project&id=' . $id, 'Project saved.');

        case 'project_delete':
            $id = (int)$_POST['id'];
            $st = $pdo->prepare('SELECT path FROM ltj_project_images WHERE project_id = ?');
            $st->execute([$id]);
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $p) @unlink(LTJ_ROOT . '/' . $p);
            $pdo->prepare('DELETE FROM ltj_projects WHERE id = ?')->execute([$id]);
            redirect('index.php?view=projects', 'Project deleted.');

        case 'image_delete':
            $st = $pdo->prepare('SELECT project_id, path FROM ltj_project_images WHERE id = ?');
            $st->execute([(int)$_POST['image_id']]);
            if ($img = $st->fetch()) {
                @unlink(LTJ_ROOT . '/' . $img['path']);
                $pdo->prepare('DELETE FROM ltj_project_images WHERE id = ?')->execute([(int)$_POST['image_id']]);
                redirect('index.php?view=project&id=' . $img['project_id'], 'Image removed.');
            }
            redirect('index.php?view=projects');

        case 'rates_save':
            $num = fn($v, $min, $max) => max($min, min($max, (float)$v));
            $r = $_POST['r'] ?? [];
            $rates = [
                'quality' => [],
                'buildingType' => [],
                'location' => [],
                'floorPremium' => $num($r['floorPremium'] ?? 3, 0, 50) / 100,
                'breakdown' => [],
            ];
            foreach (['basic', 'standard', 'premium'] as $k) $rates['quality'][$k] = (int)$num($r['quality'][$k] ?? 0, 100, 50000);
            foreach (['house', 'duplex', 'villa', 'apartment', 'commercial'] as $k) $rates['buildingType'][$k] = round($num($r['buildingType'][$k] ?? 1, 0.5, 3), 3);
            foreach (['trichyCity', 'trichyOutskirts', 'nearbyDistricts'] as $k) $rates['location'][$k] = round($num($r['location'][$k] ?? 1, 0.5, 3), 3);
            $sum = 0;
            foreach (['structure', 'masonry', 'electricalPlumbing', 'flooring', 'doorsWindows', 'painting', 'labourSupervision'] as $k) {
                $rates['breakdown'][$k] = (int)$num($r['breakdown'][$k] ?? 0, 0, 100);
                $sum += $rates['breakdown'][$k];
            }
            if ($sum !== 100) throw new RuntimeException("Cost breakdown percentages must add up to 100 (currently $sum).");
            setting_set('rates', $rates);
            redirect('index.php?view=rates', 'Rates updated. The website calculator now uses these values.');

        case 'company_save':
            $c = [];
            foreach (['phone' => 30, 'email' => 120, 'address' => 300, 'mapEmbedQuery' => 200, 'hours' => 100, 'facebook' => 200, 'instagram' => 200] as $k => $max) {
                $c[$k] = mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max);
            }
            if ($c['email'] !== '' && !filter_var($c['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid email address.');
            foreach (['facebook', 'instagram'] as $k) {
                if ($c[$k] !== '' && !preg_match('#^https://#', $c[$k])) throw new RuntimeException(ucfirst($k) . ' link must start with https://');
            }
            setting_set('company', $c);
            redirect('index.php?view=company', 'Company information updated.');
    }
} catch (RuntimeException $e) {
    $error = $e->getMessage();
} catch (Throwable $e) {
    error_log('[LTJ admin] ' . $e->getMessage());
    $error = 'Something went wrong. Check that MySQL is running and the DB settings in .env are correct.';
}

$title = [
    'dashboard' => 'Dashboard',
    'enquiry' => 'Enquiry Details',
    'enquiries' => 'Customer Enquiries',
    'projects' => 'Projects Portfolio',
    'project' => 'Edit Project',
    'rates' => 'Cost Calculator Rates',
    'appearance' => 'Hero Media & Page Banners',
    'company' => 'Company Information',
    'account' => 'Account & Security',
    'subscribers' => 'Newsletter Subscribers',
    'texts' => 'Website Text',
    'media' => 'Media Library',
    'seo' => 'SEO Settings',
    'content' => CMS_COLLECTIONS[$_GET['c'] ?? '']['label'] ?? 'Website Content',
    'item' => 'Edit ' . (CMS_COLLECTIONS[$_GET['c'] ?? '']['label'] ?? 'Item'),
][$view] ?? 'Dashboard';
require __DIR__ . '/partials/layout.php';
