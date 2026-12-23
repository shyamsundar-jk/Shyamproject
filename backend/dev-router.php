<?php
/**
 * Router for PHP's built-in web server, used by `php artisan serve`.
 * Mirrors the Apache .htaccess rules of this project so the site behaves the same:
 *   - private files/folders are blocked (.env, .git, backend/, database/, admin/partials/, *.sql …)
 *   - clean URLs (/about-us, /services, /projects, /contact, /admin)
 *   - no script execution inside uploads/
 *   - 404.html for unknown pages
 * Not reachable through Apache (backend/ is "Require all denied").
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$path = '/' . ltrim(str_replace('\\', '/', rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH))), '/');

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$send = static function (int $code, string $file, string $type = 'text/html; charset=UTF-8'): bool {
    http_response_code($code);
    header('Content-Type: ' . $type);
    readfile($file);
    return true;
};
$forbidden = static function (): bool {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo '403 Forbidden';
    return true;
};
$notFound = static fn(): bool => $send(404, $root . '/404.html');

$runPhp = static function (string $file, string $script): bool {
    $_SERVER['SCRIPT_FILENAME'] = $file;
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $script;
    chdir(dirname($file));
    require $file;
    return true;
};

return (static function () use ($root, $path, $send, $forbidden, $notFound, $runPhp): bool {
    // ---- Blocked paths (same as the .htaccess deny rules) ----
    if (str_contains($path, "\0") || preg_match('#(^|/)\.\.(/|$)#', $path)) return $notFound();
    foreach (explode('/', trim($path, '/')) as $seg) {
        if ($seg !== '' && $seg[0] === '.') return $forbidden();            // .env, .git, .htaccess …
    }
    if (preg_match('/\.(sql|md|log|ini|bat|ps1)$/i', $path)) return $forbidden();
    if ($path === '/artisan') return $forbidden();
    if (preg_match('#^/backend(/|$)#i', $path) && !preg_match('#^/backend/api/[A-Za-z0-9_-]+\.php$#', $path)) return $forbidden();
    if (preg_match('#^/(database|admin/partials)(/|$)#i', $path)) return $forbidden();
    if (preg_match('#^/uploads/.*\.(php\d?|phtml|phar|pl|py|cgi|sh|html?)$#i', $path)) return $forbidden();

    // ---- Admin ----
    if (preg_match('#^/(admin|admin-login|admin/login(\.php)?)$#', $path)) {
        header('Location: /admin/', true, 301);
        return true;
    }
    if ($path === '/admin/' || $path === '/admin/index.php') return $runPhp($root . '/admin/index.php', '/admin/index.php');

    // ---- Real files and folders ----
    $file = $root . $path;
    if (is_file($file)) return false;                                     // built-in server serves it / runs the .php
    if (is_dir($file)) {
        if ($path !== '/' && !str_ends_with($path, '/')) { header('Location: ' . $path . '/', true, 301); return true; }
        if (is_file($file . 'index.html') || is_file($file . 'index.php')) return false;
        return $forbidden();                                              // Options -Indexes
    }

    // ---- Clean URLs ----
    $pages = ['/home' => 'index.html', '/about-us' => 'about.html', '/services' => 'services.html',
              '/projects' => 'projects.html', '/contact' => 'contact.html',
              '/house-designs' => 'index.html', '/house-designs/' => 'index.html', '/house-designs.html' => 'index.html'];
    if (isset($pages[$path])) return $send(200, $root . '/' . $pages[$path]);

    return $notFound();
})();
