import pytest
from playwright.sync_api import expect


BASE_URL = "http://localhost/Playwright_Web_witryna_uszkodzona/"


# 1. Sprawdzenie otwarcia strony głównej
def test_home_page_opens(page):
    response = page.goto(BASE_URL)

    assert response is not None
    assert response.status == 200

    expect(page).to_have_title("Strona główna | WebTest Lab")


# 2. Sprawdzenie widoczności głównego nagłówka
def test_main_heading_is_visible(page):
    page.goto(BASE_URL)

    expect(
        page.get_by_role(
            "heading",
            name="Testuj. Sprawdzaj. Znajduj błędy."
        )
    ).to_be_visible()


# 3. Sprawdzenie linków nawigacyjnych
@pytest.mark.parametrize(
    ("link_name", "expected_path"),
    [
        ("Start", "index.php"),
        ("Logowanie", "login.php"),
        ("Rejestracja", "register.php"),
        ("Kontakt", "contact.php"),
    ],
)
def test_main_navigation_links(page, link_name, expected_path):
    page.goto(BASE_URL)

    navigation = page.get_by_role(
        "navigation",
        name="Menu główne"
    )

    navigation.get_by_role(
        "link",
        name=link_name
    ).click()

    expect(page).to_have_url(f"{BASE_URL}{expected_path}")


# 4. Sprawdzenie głównego przycisku
def test_main_button_opens_login_module(page):
    page.goto(BASE_URL)

    main_button = page.get_by_role(
        "link",
        name="Rozpocznij testowanie"
    )

    main_button.click()
    print("Aktualny adres:", page.url)
    expect(page).to_have_url(f"{BASE_URL}login.php")