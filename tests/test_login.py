import pytest
from playwright.sync_api import expect


BASE_URL = "http://localhost/Playwright_Web_witryna_uszkodzona/"


# 1. Sprawdzenie widoczności formularza logowania
def test_login_form_is_visible(page):
    page.goto(BASE_URL + "login.php")

    login_form = page.locator("form")

    expect(login_form).to_be_visible()
    expect(page.get_by_label("Login")).to_be_visible()
    expect(page.get_by_label("Hasło")).to_be_visible()
    expect(page.get_by_role("button", name="Zaloguj")).to_be_visible()


# 2. Sprawdzenie możliwości wpisania loginu i hasła
def test_login_fields_accept_input(page):
    page.goto(BASE_URL + "login.php")

    login_field = page.get_by_label("Login")
    password_field = page.get_by_label("Hasło")

    login_field.fill("student")
    password_field.fill("Password123")

    expect(login_field).to_have_value("student")
    expect(password_field).to_have_value("Password123")


# 3. Sprawdzenie poprawnego uwierzytelnienia
def test_login_with_correct_credentials(page):
    page.goto(BASE_URL + "login.php")

    page.get_by_label("Login").fill("student")
    page.get_by_label("Hasło").fill("Password123")

    page.get_by_role("button", name="Zaloguj").click()

    # Po zalogowaniu powinien być widoczny link do panelu.
    expect(page.get_by_role("link", name="Panel")).to_be_visible()


# 4. Sprawdzenie przekierowania do panelu po zalogowaniu
def test_successful_login_redirects_to_panel(page):
    page.goto(BASE_URL + "login.php")

    page.get_by_label("Login").fill("student")
    page.get_by_label("Hasło").fill("Password123")

    page.get_by_role("button", name="Zaloguj").click()

    expect(page).to_have_url(BASE_URL + "panel.php")
    expect(
        page.get_by_role("heading", name="Panel użytkownika")
    ).to_be_visible()


# 5. Sprawdzenie komunikatu po podaniu niepoprawnych danych
def test_login_with_incorrect_credentials_shows_error(page):
    page.goto(BASE_URL + "login.php")

    page.get_by_label("Login").fill("student")
    page.get_by_label("Hasło").fill("WrongPassword123")

    page.get_by_role("button", name="Zaloguj").click()

    expect(page).to_have_url(BASE_URL + "login.php")

    expect(page.get_by_role("alert")).to_have_text(
        "Nieprawidłowy login lub hasło"
    )


# 6. Sprawdzenie blokady dostępu do panelu po nieudanym logowaniu
def test_incorrect_login_does_not_allow_access_to_panel(page):
    page.goto(BASE_URL + "login.php")

    page.get_by_label("Login").fill("student")
    page.get_by_label("Hasło").fill("WrongPassword123")

    page.get_by_role("button", name="Zaloguj").click()

    expect(page.get_by_role("alert")).to_be_visible()

    # Próba bezpośredniego wejścia do panelu.
    page.goto(BASE_URL + "panel.php")

    expect(page).to_have_url(BASE_URL + "login.php")
    expect(
        page.get_by_role("heading", name="Logowanie")
    ).to_be_visible()
