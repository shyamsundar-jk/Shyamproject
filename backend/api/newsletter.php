<?php
/**
 * POST backend/api/newsletter.php  (JSON body: {email, lang, website})
 * Stores a newsletter sign-up. Listed in Admin > Subscribers.
 */
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'method_not_allowed'], 405);

$in = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($in)) $in = $_POST;
if (!empty($in['website'])) json_out(['ok' => true]); // honeypot

$email = mb_substr(trim((string)($in['email'] ?? '')), 0, 120);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'validation', 'fields' => ['email']], 422);
$lang = ($in['lang'] ?? '') === 'ta' ? 'ta' : 'en';

try {
    $pdo = db();
    $st = $pdo->prepare('SELECT COUNT(*) FROM ltj_subscribers WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $st->execute([client_ip()]);
    if ((int)$st->fetchColumn() >= 5) json_out(['ok' => false, 'error' => 'rate_limited'], 429);
    // Already subscribed → still report success (don't reveal who is on the list)
    $pdo->prepare('INSERT IGNORE INTO ltj_subscribers (email, lang, ip) VALUES (?, ?, ?)')->execute([mb_strtolower($email), $lang, client_ip()]);
    json_out(['ok' => true]);
} catch (Throwable $e) {
    error_log('[LTJ newsletter] ' . $e->getMessage());
    json_out(['ok' => false, 'error' => 'server'], 500);
}
