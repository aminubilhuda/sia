import requests

BASE_URL = "http://localhost:8000"

def test_post_login_with_valid_credentials():
    url = f"{BASE_URL}/login"
    payload = {
        "email": "admin@siakad.sch.id",
        "password": "password"
    }

    try:
        response = requests.post(url, data=payload, timeout=30, allow_redirects=False)
    except requests.RequestException as e:
        assert False, f"Request failed: {e}"

    # The server should respond with 302 redirect to admin dashboard or intended page
    assert response.status_code == 302, f"Expected status code 302 but got {response.status_code}"

    # Check for Location header existence and non-empty redirect location
    location_header = response.headers.get("Location")
    assert location_header is not None and location_header != "", "Redirect location header is missing or empty"

    # Additional validation could be that location is not /login (login page)
    assert not location_header.endswith("/login"), "Redirect location should not redirect back to /login for valid credentials"

test_post_login_with_valid_credentials()
