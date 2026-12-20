<?php
$pageTitle = $pageTitle ?? 'Panel szkoleniowy';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111d33">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | WebTest Lab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true">W</span>
            <span>WebTest Lab<small>Browser testing playground</small></span>
        </a>
        <nav class="main-nav" aria-label="Menu główne">
            <a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Start</a>
            <a href="login.php" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>Logowanie</a>
            <a href="register.php" <?= $currentPage === 'register.php' ? 'aria-current="page"' : '' ?>>Rejestracja</a>
            <a href="contact.php" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>>Kontakt</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="panel.php" <?= $currentPage === 'panel.php' ? 'aria-current="page"' : '' ?>>Panel</a>
                <a href="records.php" <?= $currentPage === 'records.php' ? 'aria-current="page"' : '' ?>>Użytkownicy</a>
                <a href="logout.php">Wyloguj</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
