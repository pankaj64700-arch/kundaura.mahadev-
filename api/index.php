<?php

// Vercel sends page requests to this front controller. Keep this list explicit
// so a request cannot include arbitrary files from the repository.
$pages = [
    'index.php',
    'about.php',
    'announcements.php',
    'contact.php',
    'donate.php',
    'events.php',
    'gallery.php',
    'history.php',
    'privacy-policy.php',
    'seva-booking.php',
    'terms.php',
];

$page = isset($_GET['page']) ? basename((string) $_GET['page']) : 'index.php';

if (!in_array($page, $pages, true)) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

// Existing page files use relative includes, so run them from the project root.
chdir(dirname(__DIR__));

require __DIR__ . '/../' . $page;
