<?php
session_start();
require __DIR__ . '/config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Baza użytkowników';
$searchTerm = trim($_GET['q'] ?? '');
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_record'])) {
    $recordId = (int) ($_POST['registration_id'] ?? 0);
    if ($recordId > 0) {
        $delete = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
        $delete->execute(['id' => $recordId]);
        if ($delete->rowCount() > 0) {
            $successMessage = 'Rekord został usunięty';
        } else {
            $errorMessage = 'Nie znaleziono rekordu do usunięcia';
        }
    }
}

if ($searchTerm !== '') {
    $statement = $pdo->prepare('SELECT id, display_name, email, account_type, city_code, created_at FROM registrations WHERE display_name = :search OR email = :search ORDER BY id DESC');
    $statement->execute(['search' => $searchTerm]);
} else {
    $statement = $pdo->query('SELECT id, display_name, email, account_type, city_code, created_at FROM registrations ORDER BY id DESC');
}
$registrations = $statement->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <p class="eyebrow">Dane zapisane w MySQL</p>
    <h1>Baza użytkowników</h1>
    <p class="muted">Lista kont utworzonych przez formularz rejestracji. Możesz wyszukać osobę lub usunąć wybrany rekord.</p>

    <?php if ($successMessage !== ''): ?>
        <div class="notice success" role="status"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($errorMessage !== ''): ?>
        <div class="notice error" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="get" action="records.php" class="search-form">
        <div class="form-field">
            <label for="records-search">Szukaj po imieniu, nazwisku lub e-mailu</label>
            <input id="records-search" name="q" type="search" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>" placeholder="Np. Anna lub example.test">
        </div>
        <button class="button primary" type="submit">Szukaj</button>
        <a class="button secondary" href="records.php">Wyczyść</a>
    </form>

    <p class="muted">Liczba znalezionych rekordów: <strong><?= count($registrations) ?></strong></p>

    <?php if ($registrations): ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Użytkownik</th><th>E-mail</th><th>Typ konta</th><th>Miasto</th><th>Akcja</th></tr>
                </thead>
                <tbody>
                <?php foreach ($registrations as $registration): ?>
                    <tr>
                        <td><?= htmlspecialchars($registration['display_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($registration['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($registration['account_type'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($registration['city_code'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="post" action="records.php<?= $searchTerm !== '' ? '?q=' . urlencode($searchTerm) : '' ?>" onsubmit="return confirm('Czy na pewno usunąć ten rekord?')">
                                <input type="hidden" name="record_id" value="<?= (int) $registration['id'] ?>">
                                <button class="button danger small" type="submit" name="delete_record" value="1">Usuń</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="notice info" role="status">Brak rekordów spełniających kryteria wyszukiwania.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
