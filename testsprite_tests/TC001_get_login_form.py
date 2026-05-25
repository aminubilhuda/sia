import requests
from requests.auth import HTTPBasicAuth

def test_get_login_form():
    base_url = "http://localhost:8000"
    url = f"{base_url}/login"
    auth = HTTPBasicAuth("admin@siakad.sch.id", "password")
    headers = {
        "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"
    }
    try:
        response = requests.get(url, headers=headers, timeout=30)
        # According to PRD, /login GET does not require authentication
        # So no auth provided for the request
        assert response.status_code == 200, f"Expected 200 OK, got {response.status_code}"
        # Check that response contains some indicative login view content (basic check)
        assert "login" in response.text.lower() or "<form" in response.text.lower(), "Response does not seem to contain login view"
    except requests.RequestException as e:
        assert False, f"Request failed: {e}"

test_get_login_form()