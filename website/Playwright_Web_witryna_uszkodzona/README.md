# WebTest Lab – ćwiczenie samodzielne (część 03)

To jest druga wersja aplikacji WebTest Lab przeznaczona do samodzielnego testowania z użyciem Python, pytest i Playwright.

## Wymagania
- XAMPP (Apache i MySQL)
- PHP z rozszerzeniami PDO i PDO MySQL
- MySQL/MariaDB
- Python, pytest i Playwright (środowisko testowe przygotowane według części 01)

## Instalacja w Windows
1. Rozpakuj folder `playwright-learning` do `C:\xampp\htdocs\`.
2. Uruchom Apache i MySQL w XAMPP.
3. Otwórz `http://localhost/phpmyadmin/`.
4. Zaimportuj plik `database.sql` znajdujący się w folderze aplikacji.
5. Otwórz `http://localhost/playwright-learning/`.

## Instalacja na macOS
1. Skopiuj folder `playwright-learning` do `/Applications/XAMPP/xamppfiles/htdocs/`.
2. Uruchom Apache i MySQL.
3. Zaimportuj `database.sql` w phpMyAdmin.
4. Otwórz `http://localhost/playwright-learning/`.

## Konto demonstracyjne
- Login: `student`
- Hasło: `Password123`

## Funkcjonalności aplikacji
- strona główna i nawigacja;
- logowanie, sesja i panel użytkownika;
- rejestracja kont zapisywanych w bazie;
- formularz kontaktowy zapisujący wiadomości w bazie;
- lista zarejestrowanych użytkowników;
- wyszukiwanie rekordów;
- usuwanie wybranego rekordu.

## Baza danych
Import `database.sql` tworzy bazę `playwright_learning` i tabele `users`, `registrations` oraz `contact_messages`. Dodaje również konto demonstracyjne i przykładowe rekordy rejestracji. Ustawienia połączenia znajdują się w `config.php` i odpowiadają domyślnej instalacji XAMPP (`root`, puste hasło).

## Organizacja pracy
Aplikację uruchamiaj z katalogu `htdocs`. Jej kopię umieść w katalogu `website` projektu PyCharm, a testy w katalogu `tests`. Po każdej poprawce otrzymanej od prowadzącego i po przejściu odpowiedniego testu skopiuj zaktualizowane pliki z `htdocs` do `website`, a następnie wykonaj commit i push.

Aplikacja jest lokalnym materiałem dydaktycznym. Nie udostępniaj jej publicznie i nie używaj prawdziwych danych osobowych.
