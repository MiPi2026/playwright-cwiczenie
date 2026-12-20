from playwright.sync_api import expect


BASE_URL = "http://localhost/Playwright_Web_witryna_uszkodzona/"


# 1. Zalogowany użytkownik powinien mieć dostęp do panelu
def test_logged_user_can_access_panel(page):
    page.goto(BASE_URL + "login.php")

    page.get_by_label("Login").fill("student")
    page.get_by_label("Hasło").fill("Password123")

    page.get_by_role("button", name="Zaloguj").click()

    expect(page).to_have_url(BASE_URL + "panel.php")
    expect(
        page.get_by_role("heading", name="Panel użytkownika")
    ).to_be_visible()


# 2. Niezalogowany użytkownik nie powinien mieć dostępu do panelu
def test_guest_cannot_access_panel(page):
    page.goto(BASE_URL + "panel.php")
    print("Aktualny adres:", page.url)

    expect(page).to_have_url(BASE_URL + "login.php")
    expect(
        page.get_by_role("heading", name="Logowanie")
    ).to_be_visible()