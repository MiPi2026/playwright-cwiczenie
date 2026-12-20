<?php
session_start();
require __DIR__ . '/config.php';

$pageTitle = 'Kontakt';
$errors = [];
$successMessage = '';
$name = '';
$email = '';
$topic = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['sender_name'] ?? '');
    $email = trim($_POST['sender_email'] ?? '');
    $topic = trim($_POST['message_topic'] ?? '');
    $message = trim($_POST['message_body'] ?? '');

    if ($name === '') $errors[] = 'Podaj imię';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Podaj prawidłowy adres e-mail';
    if (!in_array($topic, ['question', 'problem', 'other'], true)) $errors[] = 'Wybierz temat wiadomości';
    if (mb_strlen($message) < 10) $errors[] = 'Wiadomość musi mieć co najmniej 10 znaków';

    if (!$errors) {
        $statement = $pdo->prepare('INSERT INTO contact_messages (sender_name, sender_email, topic, message_body) VALUES (:name, :email, :topic, :message)');
        $statement->execute(['name' => $name, 'email' => $email, 'topic' => $topic, 'message' => $message]);
        $successMessage = 'Nie udało się wysłać wiadomości';
        $name = $email = $topic = $message = '';
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <p class="eyebrow">Napisz do nas</p>
    <h1>Formularz kontaktowy</h1>
    <?php if ($errors): ?>
        <div class="notice error" role="alert">
            <ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <?php if ($successMessage !== ''): ?>
        <div class="notice success" role="status"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post" action="contact.php">
        <div class="form-field">
            <label for="sender">Imię</label>
            <input id="sender" name="sender_name" type="text" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-field">
            <label for="sender-mail">Adres e-mail</label>
            <input id="sender-mail" name="sender_email" type="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-field">
            <label for="topic">Temat wiadomości</label>
            <select id="topic" name="message_topic">
                <option value="">Wybierz temat</option>
                <option value="question" <?= $topic === 'question' ? 'selected' : '' ?>>Pytanie</option>
                <option value="problem" <?= $topic === 'problem' ? 'selected' : '' ?>>Zgłoszenie problemu</option>
                <option value="other" <?= $topic === 'other' ? 'selected' : '' ?>>Inny temat</option>
            </select>
        </div>
        <div class="form-field">
            <label for="message">Treść wiadomości</label>
            <textarea id="message" name="message_body" rows="5"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        <button class="button primary" type="submit">Wyślij wiadomość</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
