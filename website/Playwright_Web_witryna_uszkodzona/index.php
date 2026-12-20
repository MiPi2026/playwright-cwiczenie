<?php
session_start();
$pageTitle = 'Strona główna';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Środowisko szkoleniowe · Playwright</p>
        <h1>Testuj. Sprawdzaj.<br><span>Znajduj błędy.</span></h1>
        <p class="lead">Witaj w WebTest Lab — miejscu, w którym poznasz automatyzację testów przeglądarkowych na przykładzie działającej aplikacji internetowej.</p>
        <div class="actions">
            <a class="button primary" href="contact.php">Rozpocznij testowanie <span aria-hidden="true">→</span></a>
            <a class="button secondary" href="register.php">Utwórz konto</a>
        </div>
    </div>
    <aside class="hero-aside" aria-label="Informacje o środowisku">
        <p class="hero-aside-label">Twoje środowisko testowe</p>
        <div class="status-line"><span class="status-dot"></span> Aplikacja demonstracyjna</div>
        <div class="status-line"><span class="status-dot"></span> Formularze i walidacja</div>
        <div class="status-line"><span class="status-dot"></span> Logowanie i sesje</div>
        <p class="hero-aside-foot">Przygotowane do ćwiczeń z Pythonem, pytest i Playwright.</p>
    </aside>
</section>

<div class="section-heading">
    <div>
        <p class="eyebrow">Moduły aplikacji</p>
        <h2>Wybierz obszar do przetestowania</h2>
    </div>
    <p>Każdy moduł to nowe scenariusze testowe.</p>
</div>

<section class="card-grid">
    <article class="card">
        <div class="card-icon" aria-hidden="true">01</div>
        <h2>Logowanie</h2>
        <p>Sprawdź poprawne i niepoprawne dane, wymagane pola, komunikaty oraz dostęp do panelu.</p>
        <a href="login.php">Otwórz formularz</a>
    </article>
    <article class="card">
        <div class="card-icon" aria-hidden="true">02</div>
        <h2>Rejestracja</h2>
        <p>Przetestuj pola tekstowe, hasło, przyciski radio, listę wyboru, checkbox i walidację.</p>
        <a href="register.php">Otwórz formularz</a>
    </article>
    <article class="card">
        <div class="card-icon" aria-hidden="true">03</div>
        <h2>Kontakt</h2>
        <p>Przećwicz formularz z listą wyboru, polem tekstowym oraz komunikatem po wysłaniu.</p>
        <a href="contact.php">Otwórz formularz</a>
    </article>
    <article class="card">
        <div class="card-icon" aria-hidden="true">04</div>
        <h2>Baza użytkowników</h2>
        <p>Sprawdź listę zapisanych kont, wyszukaj rekord i przetestuj jego usuwanie.</p>
        <a href="records.php">Otwórz bazę</a>
    </article>
</section>

<section class="notice info">
    <strong>Konto demonstracyjne</strong>
    <div class="demo-credentials">
        <span>Login: <strong>student</strong></span>
        <span>Hasło: <strong>Password123</strong></span>
    </div>
    <p class="muted">Konto służy wyłącznie do ćwiczeń. Nie używaj tych danych w innych serwisach.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
