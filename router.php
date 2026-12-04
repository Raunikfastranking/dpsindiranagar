<?php
// Router for PHP's built-in dev server — mirrors the IIS rewrite rules in web.config.
// Usage: php -S localhost:8000 router.php

$root = __DIR__;
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$staticExt = 'jpe?g|png|gif|css|js|pdf|svg|ico|webp|apk|zip|rar|txt|xml|json|mp4|webm|ogg|map|woff2?|ttf|eot';

// Serve real files as-is (static assets + direct .php hits).
$candidate = realpath($root . $uri);
if ($uri !== '/' && $candidate !== false && is_file($candidate) && strpos($candidate, $root) === 0) {
    return false;
}

// Rule: strip trailing slash on non-directories (301, same as IIS).
if ($uri !== '/' && substr($uri, -1) === '/' && !is_dir($root . rtrim($uri, '/'))) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . rtrim($uri, '/') . ($qs ? "?$qs" : ''), true, 301);
    exit;
}

$rel = trim($uri, '/');
$target = null;
$params = [];

switch (true) {
    // /proxy/name -> /proxy/name.php
    case preg_match('#^proxy/([A-Za-z0-9_-]+)$#i', $rel, $m) === 1:
        $target = "proxy/{$m[1]}.php";
        break;

    // Directory index support (also covers /)
    case $rel === '' || is_file("$root/$rel/index.php"):
        $target = $rel === '' ? 'index.php' : "$rel/index.php";
        break;

    // /home and /index -> index.php
    case preg_match('#^(home|index)$#i', $rel) === 1:
        $target = 'index.php';
        break;

    // /blog/slug -> detail.php?slug=
    case preg_match('#^blog/([A-Za-z0-9-]+)$#i', $rel, $m) === 1:
        $target = 'detail.php';
        $params['slug'] = $m[1];
        break;

    // /view/slug -> detail-view.php?slug=
    case preg_match('#^view/([A-Za-z0-9-]+)$#i', $rel, $m) === 1:
        $target = 'detail-view.php';
        $params['slug'] = $m[1];
        break;

    // Clean URL -> existing .php file
    case !preg_match("#\\.($staticExt)$#i", $rel) && is_file("$root/$rel.php"):
        $target = "$rel.php";
        break;

    // CMS pages when no local .php stub exists -> page-template.php?page=
    case preg_match('#^[^/]+$#', $rel) === 1 && !preg_match("#\\.($staticExt)$#i", $rel):
        $target = 'page-template.php';
        $params['page'] = $rel;
        break;
}

if ($target === null || !is_file("$root/$target")) {
    http_response_code(404);
    $target = is_file("$root/404.php") ? '404.php' : null;
}

if ($target === null) {
    echo '404 Not Found';
    exit;
}

// Rewritten params take precedence; keep existing query string params.
$_GET = array_merge($params, $_GET);
$_REQUEST = array_merge($params, $_REQUEST);

$_SERVER['SCRIPT_FILENAME'] = "$root/$target";
$_SERVER['SCRIPT_NAME'] = "/$target";
$_SERVER['PHP_SELF'] = "/$target";

require "$root/$target";
