import requests
from bs4 import BeautifulSoup

def test_post_login_with_invalid_credentials():
    base_url = "http://localhost:8000"
    login_url = f"{base_url}/login"

    invalid_email = "invalid@example.com"
    invalid_password = "wrongpassword"

    session = requests.Session()

    # First, fetch the login page to get CSRF token
    try:
        get_resp = session.get(login_url, timeout=30)
        assert get_resp.status_code == 200, f"Expected 200 from GET /login but got {get_resp.status_code}"

        # Parse CSRF token from the HTML
        soup = BeautifulSoup(get_resp.text, 'html.parser')
        token_input = soup.find('input', {'name': '_token'})
        assert token_input is not None, "CSRF token input not found in login form"
        csrf_token = token_input.get('value')
        assert csrf_token, "CSRF token value not found or empty"

        # Prepare payload with CSRF token
        payload = {
            "_token": csrf_token,
            "email": invalid_email,
            "password": invalid_password
        }

        # POST login with invalid credentials
        post_resp = session.post(login_url, data=payload, allow_redirects=False, timeout=30)
    except requests.RequestException as e:
        assert False, f"Request failed: {e}"

    # Validate 302 redirect
    assert post_resp.status_code == 302, f"Expected status code 302 but got {post_resp.status_code}"

    location = post_resp.headers.get("Location", "")
    assert location.endswith("/login") or "/login" in location, f"Expected redirect to /login but got {location}"


# Run the test

test_post_login_with_invalid_credentials()