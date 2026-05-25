import requests
from bs4 import BeautifulSoup

BASE_URL = "http://localhost:8000"
TIMEOUT = 30

ADMIN_EMAIL = "admin@siakad.sch.id"
ADMIN_PASSWORD = "password"


def get_csrf_token(session, url):
    response = session.get(url, timeout=TIMEOUT)
    assert response.status_code == 200, f"Expected 200 from {url}, got {response.status_code}"
    soup = BeautifulSoup(response.text, 'html.parser')
    token_input = soup.find('input', {'name': '_token'})
    assert token_input is not None, f"CSRF token input not found on {url}"
    return token_input.get('value')


def login(session):
    login_url = f"{BASE_URL}/login"
    csrf_token = get_csrf_token(session, login_url)
    login_data = {
        '_token': csrf_token,
        'email': ADMIN_EMAIL,
        'password': ADMIN_PASSWORD
    }
    response = session.post(login_url, data=login_data, allow_redirects=False, timeout=TIMEOUT)
    assert response.status_code == 302, f"Expected 302 redirect on login, got {response.status_code}"
    location = response.headers.get('Location', '')
    assert location, "Login redirect missing Location header"
    return response


def test_put_update_sekolah_with_valid_data():
    session = requests.Session()

    # Login first to get authenticated session and CSRF token
    login(session)

    # Step 1: Get CSRF token for create form
    create_form_url = f"{BASE_URL}/admin/sekolah/create"
    csrf_token = get_csrf_token(session, create_form_url)

    # Step 2: Create a new sekolah resource to update later
    create_url = f"{BASE_URL}/admin/sekolah"
    new_school_data = {
        '_token': csrf_token,
        'npsn': "12345678",
        'nama_sekolah': "Sekolah Test Update",
        'alamat': "Jl. Testing No. 1",
        'telepon': "02112345678",
        'email': "sekolahupdate@example.com",
        'website': "https://sekolahupdate.test",
        'kepala_sekolah': "Dr. Update",
    }

    create_response = session.post(create_url, data=new_school_data, allow_redirects=False, timeout=TIMEOUT)
    assert create_response.status_code == 302, f"Expected 302 redirect on create, got {create_response.status_code}"
    location = create_response.headers.get("Location")
    assert location, "Create redirect missing Location header"

    # Extract the created sekolah ID from the redirect URL or by listing sekolah
    # Location usually to /admin/sekolah
    sekolah_id = None
    if location.startswith("/admin/sekolah/"):
        parts = location.strip("/").split("/")
        if len(parts) == 2:
            sekolah_id = parts[1]
    if not sekolah_id:
        # fallback: parse from list response content
        list_url = f"{BASE_URL}/admin/sekolah"
        list_response = session.get(list_url, timeout=TIMEOUT)
        assert list_response.status_code == 200, f"Expected 200 on sekolah list, got {list_response.status_code}"
        # The test environment specifics unknown so raising error
        raise ValueError("Cannot determine the sekolah ID from creation response")

    # Step 3: Get CSRF token for edit form
    edit_form_url = f"{BASE_URL}/admin/sekolah/{sekolah_id}/edit"
    csrf_token = get_csrf_token(session, edit_form_url)

    # Step 4: Update the sekolah record with PUT
    update_url = f"{BASE_URL}/admin/sekolah/{sekolah_id}"
    updated_school_data = {
        '_token': csrf_token,
        '_method': 'PUT',
        'npsn': "12345678",
        'nama_sekolah': "Sekolah Test Updated",
        'alamat': "Jl. Updated No. 2",
        'telepon': "02187654321",
        'email': "sekolahupdated@example.com",
        'website': "https://sekolahupdated.test",
        'kepala_sekolah': "Dr. Updated",
    }

    put_response = session.post(update_url, data=updated_school_data, allow_redirects=False, timeout=TIMEOUT)  # Laravel handles PUT via POST with _method
    assert put_response.status_code == 302, f"Expected 302 redirect on update, got {put_response.status_code}"
    put_location = put_response.headers.get("Location")
    assert put_location is not None, "Update redirect missing Location header"

    # Step 5: Confirm update by fetching sekolah list page (200 OK)
    list_url = f"{BASE_URL}/admin/sekolah"
    confirm_response = session.get(list_url, timeout=TIMEOUT)
    assert confirm_response.status_code == 200, f"Expected 200 on sekolah list after update, got {confirm_response.status_code}"
    page_content = confirm_response.text
    assert "Sekolah Test Updated" in page_content, "Updated school name not found in sekolah list"

    # Cleanup: delete the created sekolah resource
    delete_url = f"{BASE_URL}/admin/sekolah/{sekolah_id}"
    csrf_token = get_csrf_token(session, list_url)  # get token from sekolah list page or elsewhere
    delete_data = {
        '_token': csrf_token,
        '_method': 'DELETE'
    }
    delete_response = session.post(delete_url, data=delete_data, allow_redirects=False, timeout=TIMEOUT)  # Laravel handles DELETE by POST with _method
    assert delete_response.status_code == 302, f"Expected 302 redirect on delete, got {delete_response.status_code}"


test_put_update_sekolah_with_valid_data()
