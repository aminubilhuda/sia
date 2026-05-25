import requests
from bs4 import BeautifulSoup

BASE_URL = "http://localhost:8000"
AUTH_CREDENTIALS = ("admin@siakad.sch.id", "password")
TIMEOUT = 30


def test_delete_sekolah_record():
    session = requests.Session()

    # Get login page to obtain CSRF token
    login_page_response = session.get(f"{BASE_URL}/login", timeout=TIMEOUT)
    assert login_page_response.status_code == 200, f"Failed to load login page, got {login_page_response.status_code}"

    # Parse CSRF token from login form
    soup = BeautifulSoup(login_page_response.text, 'html.parser')
    csrf_token_input = soup.find('input', {'name': '_token'})
    assert csrf_token_input and csrf_token_input.has_attr('value'), "CSRF token not found on login page"
    csrf_token = csrf_token_input['value']

    # Login to get authenticated session (POST /login) with CSRF token
    login_data = {
        "email": AUTH_CREDENTIALS[0],
        "password": AUTH_CREDENTIALS[1],
        "_token": csrf_token
    }
    login_response = session.post(f"{BASE_URL}/login", data=login_data, allow_redirects=False, timeout=TIMEOUT)
    assert login_response.status_code == 302, f"Login failed, expected 302 redirect but got {login_response.status_code}"

    # Create a new sekolah record to delete (POST /admin/sekolah)
    # Need to get CSRF token again from the create page since auth page may require fresh token
    create_page_response = session.get(f"{BASE_URL}/admin/sekolah/create", timeout=TIMEOUT)
    assert create_page_response.status_code == 200, f"Failed to load create sekolah form, got {create_page_response.status_code}"

    soup_create = BeautifulSoup(create_page_response.text, 'html.parser')
    csrf_token_input_create = soup_create.find('input', {'name': '_token'})
    assert csrf_token_input_create and csrf_token_input_create.has_attr('value'), "CSRF token not found on create sekolah page"
    csrf_token_create = csrf_token_input_create['value']

    sekolah_data = {
        "npsn": "99999999",
        "nama_sekolah": "Sekolah Test Delete",
        "alamat": "Alamat Test",
        "_token": csrf_token_create
        # add other fields if required by backend, adjust accordingly
    }
    create_response = session.post(f"{BASE_URL}/admin/sekolah", data=sekolah_data, allow_redirects=False, timeout=TIMEOUT)
    assert create_response.status_code == 302, f"Create sekolah failed, expected 302 redirect but got {create_response.status_code}"

    # Extract the sekolah ID from the redirect location or by listing sekolah records
    location = create_response.headers.get("Location")
    sekolah_id = None

    if location and location.rstrip("/").split("/")[-1].isdigit():
        sekolah_id = location.rstrip("/").split("/")[-1]

    if not sekolah_id:
        # Fallback: Try to get list and find the sekolah by name (best effort since no API details)
        list_response = session.get(f"{BASE_URL}/admin/sekolah", timeout=TIMEOUT)
        assert list_response.status_code == 200, "Failed to retrieve sekolah list to find new record"
        # Here we do not have JSON schema from PRD, so cannot parse JSON, skip extracting id if not available
        # Just fail since we can't get id
        assert False, "Could not determine sekolah id from create response"

    try:
        # Get CSRF token for delete by loading sekolah list or edit page
        edit_page_response = session.get(f"{BASE_URL}/admin/sekolah/{sekolah_id}/edit", timeout=TIMEOUT)
        assert edit_page_response.status_code == 200, f"Failed to load edit page for sekolah id {sekolah_id}"
        soup_edit = BeautifulSoup(edit_page_response.text, 'html.parser')
        csrf_token_input_edit = soup_edit.find('input', {'name': '_token'})
        assert csrf_token_input_edit and csrf_token_input_edit.has_attr('value'), "CSRF token not found on edit sekolah page"
        csrf_token_delete = csrf_token_input_edit['value']

        # Delete the created sekolah (DELETE /admin/sekolah/{sekolah})
        # Since requests lib doesn't support DELETE forms with csrf, use POST with _method=DELETE
        delete_data = {
            "_token": csrf_token_delete,
            "_method": "DELETE"
        }
        delete_response = session.post(f"{BASE_URL}/admin/sekolah/{sekolah_id}", data=delete_data, allow_redirects=False, timeout=TIMEOUT)
        assert delete_response.status_code == 302, f"Delete sekolah failed, expected 302 redirect but got {delete_response.status_code}"

        # Verify the sekolah record is removed or soft-deleted by checking the list
        list_check_response = session.get(f"{BASE_URL}/admin/sekolah", timeout=TIMEOUT)
        assert list_check_response.status_code == 200, "Failed to get sekolah list after delete"

        # We do not have a JSON response schema so just check sekolah name no longer appears in the body
        assert sekolah_data["nama_sekolah"] not in list_check_response.text, "Sekolah record still found after deletion"

    finally:
        # Cleanup: just in case the delete failed, attempt to delete again (ignore errors)
        session.post(f"{BASE_URL}/admin/sekolah/{sekolah_id}", data={"_token": csrf_token_delete, "_method": "DELETE"}, allow_redirects=False, timeout=TIMEOUT)


test_delete_sekolah_record()
