<?php
session_start();
require __DIR__ . '/config.php';

$pageTitle = 'Logowanie';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userLogin = trim($_POST['user_login'] ?? '');
    $userPassword = $_POST['user_password'] ?? '';

    if ($userLogin === '') {
        $errorMessage = 'Podaj login';
    } elseif ($userPassword === '') {
        $errorMessage = 'Podaj hasło';
    } else {
        $statement = $pdo->prepare('SELECT id, login, password_hash FROM users WHERE login = :login LIMIT 1');
        $statement->execute(['login' => $userLogin]);
        $user = $statement->fetch();

        if ($user && password_verify($userPassword, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_login'] = $user['login'];
            header('Location: panel.php');
            exit;
        }

        $errorMessage = 'Nieprawidłowy login lub hasło';
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="form-card narrow">
    <p class="eyebrow">Strefa użytkownika</p>
    <h1>Logowanie</h1>
    <p class="muted">Wprowadź dane konta, aby przejść do panelu.</p>

    <?php if ($errorMessage !== ''): ?>
        <div class="notice error" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
        <div class="form-field">
            <label for="account-name">Login</label>
            <input id="account-name" name="user_login" type="text" autocomplete="username" placeholder="Wpisz login" value="<?= htmlspecialchars($_POST['user_login'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-field">
            <label for="account-secret">Hasło</label>
            <input id="account-secret" name="user_password" type="password" autocomplete="current-password" placeholder="Wpisz hasło">
        </div>
        <button class="button primary full-width" type="submit">Zaloguj</button>
    </form>
    <p class="form-note">Nie masz konta? <a href="register.php">Zarejestruj się</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
