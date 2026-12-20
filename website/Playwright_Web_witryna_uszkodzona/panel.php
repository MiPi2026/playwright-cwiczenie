<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$pageTitle = 'Panel użytkownika';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <p class="eyebrow">Konto użytkownika</p>
    <h1>Panel użytkownika</h1>
    <div class="notice success" role="status">
        <p><strong>Witaj, <?= htmlspecialchars($_SESSION['user_login'], ENT_QUOTES, 'UTF-8') ?>!</strong></p>
        <p>Logowanie zakończyło się powodzeniem.</p>
    </div>
    <p>To jest chroniona część aplikacji. Dostęp do niej wymaga zalogowania.</p>
    <div class="actions">
        <a class="button primary" href="records.php">Przejdź do bazy użytkowników</a>
        <a class="button secondary" href="logout.php">Wyloguj się</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
