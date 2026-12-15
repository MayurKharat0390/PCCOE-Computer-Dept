<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/controllers.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = BASE_URL;
if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base)) ?: '/';
if ($path !== '/' && !str_ends_with($path, '/') && !str_contains(basename($path), '.')) $path .= '/';
track_login_activity();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !str_starts_with($path, '/admin/')) csrf_check();
    if ($path === '/' && $_SERVER['REQUEST_METHOD'] === 'GET') { home_page(); exit; }
    if (in_array($path, ['/uhv-cell/','/contact-us/'], true)) { core_page($path); exit; }
    if ($path === '/users/login/') { login_page(); exit; }
    if ($path === '/users/signup/') { signup_page(); exit; }
    if ($path === '/users/logout/') { $_SESSION=[]; session_regenerate_id(true); redirect_to('/'); }
    if ($path === '/users/profile/') { profile_page(); exit; }
    if (str_starts_with($path, '/journals/')) { journal_page($path); exit; }
    if (str_starts_with($path, '/activities/')) { activity_page($path); exit; }
    if (str_starts_with($path, '/reflections/')) { reflection_page($path); exit; }
    if ($path === '/faculty/') { faculty_page(); exit; }
    if (str_starts_with($path, '/resources/')) { resource_page($path); exit; }
    if (str_starts_with($path, '/innovations/')) { innovation_page($path); exit; }
    if ($path === '/voices/') { voice_page(); exit; }
    if ($path === '/progress/dashboard/') { progress_page(); exit; }
    if ($path === '/admin/' || str_starts_with($path, '/admin/')) { admin_route($path); exit; }
    http_response_code(404);
    echo '<!doctype html><meta charset="utf-8"><title>Not found</title><h1>Page not found</h1><a href="/">Return home</a>';
} catch (Throwable $error) {
    error_log('UHV PHP request failed: ' . $error->getMessage());
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Temporarily unavailable</title><h1>Site temporarily unavailable</h1><p>Please try again later.</p>';
}
