<?php
session_start();
require __DIR__ . '/config.php';

$pageTitle = 'Rejestracja';
$errors = [];
$successMessage = '';
$formData = [
    'display_name' => '',
    'email_address' => '',
    'new_password' => '',
    'account_type' => '',
    'city_code' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $value) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }
    $termsAccepted = isset($_POST['terms_accepted']);

    if ($formData['display_name'] === '') {
        $errors[] = 'Podaj imię i nazwisko';
    }
    if (!filter_var($formData['email_address'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Podaj prawidłowy adres e-mail';
    }
    if (strlen($formData['new_password']) < 4) {
        $errors[] = 'Hasło musi mieć co najmniej 4 znaki';
    }
    if (!in_array($formData['account_type'], ['student', 'teacher', 'other'], true)) {
        $errors[] = 'Wybierz typ konta';
    }
    if (!in_array($formData['city_code'], ['jelenia-gora', 'wroclaw', 'other'], true)) {
        $errors[] = 'Wybierz miasto';
    }
    // Celowo pominięto sprawdzenie akceptacji regulaminu.

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM registrations WHERE email = :email LIMIT 1');
        $check->execute(['email' => $formData['email_address']]);
        if ($check->fetch()) {
            $errors[] = 'Konto z tym adresem e-mail już istnieje';
        } else {
            $insert = $pdo->prepare(
                'INSERT INTO registrations (display_name, email, password_hash, account_type, city_code) VALUES (:display_name, :email, :password_hash, :account_type, :city_code)'
            );
            $insert->execute([
                'display_name' => $formData['display_name'],
                'email' => $formData['email_address'],
                'password_hash' => password_hash($formData['new_password'], PASSWORD_DEFAULT),
                'account_type' => $formData['account_type'],
                'city_code' => $formData['city_code'],
            ]);
            $successMessage = 'Dane zostały zapisane';
            $formData = array_fill_keys(array_keys($formData), '');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <p class="eyebrow">Dołącz do WebTest Lab</p>
    <h1>Rejestracja</h1>
    <p class="muted">Wypełnij formularz, aby utworzyć konto demonstracyjne.</p>

    <?php if ($errors): ?>
        <div class="notice error" role="alert">
            <p>Formularz zawiera błędy:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($successMessage !== ''): ?>
        <div class="notice success" role="status"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <div class="form-field">
            <label for="full-name">Imię i nazwisko</label>
            <input id="full-name" name="display_name" type="text" autocomplete="name" value="<?= htmlspecialchars($formData['display_name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-field">
            <label for="email-contact">Adres e-mail</label>
            <input id="email-contact" name="email_address" type="email" autocomplete="email" placeholder="nazwa@example.com" value="<?= htmlspecialchars($formData['email_address'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-field">
            <label for="new-secret">Hasło</label>
            <input id="new-secret" name="new_password" type="password" autocomplete="new-password" placeholder="Minimum 8 znaków">
        </div>
        <fieldset class="form-field choice-group">
            <legend>Typ konta</legend>
            <label><input type="radio" name="account_type" value="student" <?= $formData['account_type'] === 'student' ? 'checked' : '' ?>> Uczeń</label>
            <label><input type="radio" name="account_type" value="teacher" <?= $formData['account_type'] === 'teacher' ? 'checked' : '' ?>> Nauczyciel</label>
            <label><input type="radio" name="account_type" value="other" <?= $formData['account_type'] === 'other' ? 'checked' : '' ?>> Inna osoba</label>
        </fieldset>
        <div class="form-field">
            <label for="city-choice">Miasto</label>
            <select id="city-choice" name="city_code">
                <option value="">Wybierz miasto</option>
                <option value="jelenia-gora" <?= $formData['city_code'] === 'jelenia-gora' ? 'selected' : '' ?>>Jelenia Góra</option>
                <option value="wroclaw" <?= $formData['city_code'] === 'wroclaw' ? 'selected' : '' ?>>Wrocław</option>
                <option value="other" <?= $formData['city_code'] === 'other' ? 'selected' : '' ?>>Inne</option>
            </select>
        </div>
        <label class="check-line">
            <input type="checkbox" name="terms_accepted" value="yes">
            Akceptuję regulamin
        </label>
        <button class="button primary" type="submit">Zarejestruj</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
