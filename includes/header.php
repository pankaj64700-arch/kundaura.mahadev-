<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename((string) ($_GET['page'] ?? $_SERVER['SCRIPT_NAME']));
$navigation = [
    'index.php' => 'Home',
    'about.php' => 'About',
    'history.php' => 'History',
    'events.php' => 'Events',
    'gallery.php' => 'Gallery',
    'seva-booking.php' => 'Seva',
    'contact.php' => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#263b31">
    <meta name="description" content="Explore Kundaura Mahadev Mandir, its story, traditions, events and visitor information.">
    <title>Kundaura Mahadev Mandir</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="temple-site">
<a class="skip-link" href="#main-content">Skip to content</a>

<nav class="navbar navbar-expand-lg sticky-top temple-navbar" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand temple-brand" href="index.php" aria-label="Kundaura Mahadev Mandir home">
            <span class="brand-seal" aria-hidden="true">ॐ</span>
            <span class="brand-copy">
                <span class="brand-title">Kundaura Mahadev</span>
                <span class="brand-subtitle">A place of prayer &amp; tradition</span>
            </span>
        </a>

        <button class="navbar-toggler temple-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($navigation as $href => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $currentPage === $href ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $currentPage === $href ? ' aria-current="page"' : ''; ?>>
                            <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-warning nav-visit-link" href="donate.php">Support the Mandir</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="site-main">