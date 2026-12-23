<?php
/**
 * LTJ Construction – backend bootstrap
 * Loads .env, connects to MySQL (creating the database/tables on first run)
 * and provides small helpers shared by the API and Admin panel.
 */
declare(strict_types=1);

const LTJ_ROOT = __DIR__ . '/..';

/* ---------- .env loader ---------- */
function env(string $key, string $default = ''): string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = LTJ_ROOT . '/.env';
        if (file_exists($file)) {
            $raw = @file_get_contents($file);
            if ($raw !== false) {
                $lines = preg_split('/\r\n|\r|\n/', $raw);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
                    [$k, $v] = array_map('trim', explode('=', $line, 2));
                    $vars[$k] = trim($v, "\"'");
                }
            }
        }
    }
    return $vars[$key] ?? $default;
}

if (env('APP_DEBUG') !== 'true') {
    ini_set('display_errors', '0');
}

/* ---------- Database ---------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $host = env('DB_HOST', '127.0.0.1');
    $port = env('DB_PORT', '3306');
    $name = env('DB_DATABASE', 'ltj_construction_db');
    $opts = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", env('DB_USERNAME', 'root'), env('DB_PASSWORD'), $opts);
    } catch (PDOException $e) {
        if ((int)$e->getCode() !== 1049) throw $e; // 1049 = unknown database → create it
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) throw $e;
        $tmp = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", env('DB_USERNAME', 'root'), env('DB_PASSWORD'), $opts);
        $tmp->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", env('DB_USERNAME', 'root'), env('DB_PASSWORD'), $opts);
    }
    migrate($pdo);
    return $pdo;
}

/** Applies database/schema.sql once per change (tracked by its checksum). */
function migrate(PDO $pdo): void
{
    $sql = file_get_contents(LTJ_ROOT . '/database/schema.sql');
    $hash = md5($sql);
    try {
        $st = $pdo->prepare("SELECT svalue FROM ltj_settings WHERE skey = 'schema_version'");
        $st->execute();
        if (json_decode((string)$st->fetchColumn(), true) === $hash) return;
    } catch (PDOException $e) { /* first run: tables do not exist yet */ }
    $pdo->exec($sql);
    $pdo->prepare("INSERT INTO ltj_settings (skey, svalue) VALUES ('schema_version', ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)")
        ->execute([json_encode($hash)]);
}

/* ---------- Settings (company info, rates) ---------- */
function setting_get(string $key): ?array
{
    $st = db()->prepare('SELECT svalue FROM ltj_settings WHERE skey = ?');
    $st->execute([$key]);
    $v = $st->fetchColumn();
    return $v ? json_decode($v, true) : null;
}

function setting_set(string $key, array $value): void
{
    $st = db()->prepare('INSERT INTO ltj_settings (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)');
    $st->execute([$key, json_encode($value, JSON_UNESCAPED_UNICODE)]);
}

/* ---------- HTTP helpers ---------- */
function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function client_ip(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
