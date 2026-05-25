import re
import requests

BASE_URL = "http://localhost:8000"
USERNAME = "admin@siakad.sch.id"
PASSWORD = "password"
TIMEOUT = 30

def extract_csrf_token(html_text):
    # Look for <input type="hidden" name="_token" value="...">
    match = re.search(r'name=["\']_token["\']\s+value=["\']([^"\']+)["\']', html_text)
    if match:
        return match.group(1)
    # Sometimes the attributes order is different, try alternative pattern
    match = re.search(r'value=["\']([^"\']+)["\']\s+name=["\']_token["\']', html_text)
    if match:
        return match.group(1)
    return ''

def test_post_create_sekolah_missing_required_fields():
    session = requests.Session()
    try:
        # First, login to obtain session and CSRF token
        login_url = f"{BASE_URL}/login"
        login_page = session.get(login_url, timeout=TIMEOUT)
        # Extract CSRF token from login page
        csrf_token = extract_csrf_token(login_page.text)

        login_payload = {
            "email": USERNAME,
            "password": PASSWORD,
            "_token": csrf_token
        }
        login_response = session.post(login_url, data=login_payload, timeout=TIMEOUT, allow_redirects=False)
        # Assert login redirect success
        assert login_response.status_code == 302, f"Login failed or unexpected response {login_response.status_code}"

        # Now get CSRF token from the create sekolah page
        create_url = f"{BASE_URL}/admin/sekolah/create"
        create_page = session.get(create_url, timeout=TIMEOUT)
        csrf_token = extract_csrf_token(create_page.text)

        url = f"{BASE_URL}/admin/sekolah"

        payload = {
            # intentionally empty or missing required fields
            "_token": csrf_token
        }

        response = session.post(url, data=payload, timeout=TIMEOUT, allow_redirects=False)

        # Assert not redirect 302
        assert response.status_code != 302, f"Unexpected redirect (302) for missing required fields, response: {response.status_code}"

        # Check if status code indicates validation error or bad request
        assert response.status_code in [400, 422, 200], f"Expected validation error status code (400,422 or 200), got {response.status_code}"

        content = response.text.lower()
        assert ("npsn" in content or "nama_sekolah" in content or "required" in content or "error" in content), \
            "Validation error message not found in response content for missing required fields."

    finally:
        session.close()

test_post_create_sekolah_missing_required_fields()
