<?php
/**
 * POST backend/api/enquiry.php  (JSON body)
 * Validates and stores a customer enquiry. Returns {ok:true} only when saved.
 */
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'method_not_allowed'], 405);
}

$in = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($in)) $in = $_POST;

// Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
if (!empty($in['website'])) json_out(['ok' => true]);

$s = fn(string $k, int $max) => mb_substr(trim((string)($in[$k] ?? '')), 0, $max);
$data = [
    'name'     => $s('name', 80),
    'mobile'   => preg_replace('/[\s-]/', '', $s('mobile', 20)),
    'email'    => $s('email', 120),
    'location' => $s('location', 120),
    'type'     => $s('type', 30),
    'area'     => $s('area', 10),
    'budget'   => $s('budget', 10),
    'message'  => $s('message', 1000),
    'lang'     => ($in['lang'] ?? '') === 'ta' ? 'ta' : 'en',
];

$types = ['house', 'villa', 'duplex', 'apartment', 'commercial', 'renovation', 'interior', 'planning', 'other'];
$errors = [];
if (mb_strlen($data['name']) < 2) $errors[] = 'name';
if (!preg_match('/^(\+?91)?[6-9]\d{9}$/', $data['mobile'])) $errors[] = 'mobile';
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'email';
if (mb_strlen($data['location']) < 2) $errors[] = 'location';
if (!in_array($data['type'], $types, true)) $errors[] = 'type';
if ($data['area'] !== '' && !ctype_digit($data['area'])) $errors[] = 'area';
if ($data['budget'] !== '' && !in_array($data['budget'], ['1', '2', '3', '4', '5'], true)) $errors[] = 'budget';
if ($errors) json_out(['ok' => false, 'error' => 'validation', 'fields' => $errors], 422);

try {
    $pdo = db();
    // Basic flood protection: max 5 enquiries per IP per hour
    $st = $pdo->prepare('SELECT COUNT(*) FROM ltj_enquiries WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $st->execute([client_ip()]);
    if ((int)$st->fetchColumn() >= 5) json_out(['ok' => false, 'error' => 'rate_limited'], 429);

    $st = $pdo->prepare('INSERT INTO ltj_enquiries (name, mobile, email, location, type, area, budget, message, lang, ip)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $st->execute([$data['name'], $data['mobile'], $data['email'] ?: null, $data['location'], $data['type'],
                  $data['area'] ?: null, $data['budget'] ?: null, $data['message'] ?: null, $data['lang'], client_ip()]);
    json_out(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
    error_log('[LTJ enquiry] ' . $e->getMessage());
    json_out(['ok' => false, 'error' => 'server'], 500);
}
