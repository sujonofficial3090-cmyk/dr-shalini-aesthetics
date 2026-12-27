<?php
/**
 * Clean URL Router for PHP Built-in Server
 * Preserves WordPress-style permalink structure for Dr. Shalini Aesthetics
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';

// Serve static files directly when they exist
$static_file = __DIR__ . $uri;
if ($uri !== '/' && is_file($static_file)) {
    return false;
}

require_once __DIR__ . '/includes/data.php';

$current_path = $uri;

if ($uri === '/') {
    require __DIR__ . '/pages/home.php';
} elseif ($uri === '/about' || $uri === '/team') {
    $current_path = '/about';
    require __DIR__ . '/pages/about.php';
} elseif ($uri === '/procedures') {
    require __DIR__ . '/pages/procedures-index.php';
} elseif (preg_match('#^/procedure/([a-z0-9-]+)$#', $uri, $matches)) {
    $slug = $matches[1];
    if (!isset($procedures[$slug])) {
        http_response_code(404);
        $slug = array_key_first($procedures);
    }
    $procedure = $procedures[$slug];
    require __DIR__ . '/pages/procedure.php';
} elseif ($uri === '/before-after' || $uri === '/gallery') {
    $current_path = '/before-after';
    require __DIR__ . '/pages/gallery.php';
} elseif ($uri === '/journal' || $uri === '/blog') {
    $current_path = '/journal';
    require __DIR__ . '/pages/journal.php';
} elseif ($uri === '/contact') {
    require __DIR__ . '/pages/contact.php';
} else {
    http_response_code(404);
    require __DIR__ . '/pages/home.php';
}
