import requests
import re

BASE_URL = "http://localhost:8000"
USERNAME = "admin@siakad.sch.id"
PASSWORD = "password"
TIMEOUT = 30

def test_post_admin_logout_with_authentication():
    session = requests.Session()
    try:
        # Get login page to retrieve CSRF token
        login_url = f"{BASE_URL}/login"
        login_page_resp = session.get(login_url, timeout=TIMEOUT)
        assert login_page_resp.status_code == 200, f"Expected 200 OK on GET /login, got {login_page_resp.status_code}"

        # Extract CSRF token from login page HTML using regex
        match = re.search(r'name=["\']_token["\'] value=["\']([^"\']+)["\']', login_page_resp.text)
        assert match is not None, "CSRF token input not found in login form"
        csrf_token = match.group(1)

        # Login to obtain authenticated session
        login_data = {
            "email": USERNAME,
            "password": PASSWORD,
            "_token": csrf_token
        }
        login_resp = session.post(login_url, data=login_data, allow_redirects=False, timeout=TIMEOUT)
        assert login_resp.status_code == 302, f"Expected 302 redirect on login, got {login_resp.status_code}"
        assert "Location" in login_resp.headers, "Login response missing Location header"
        
        # Post to /admin/logout using authenticated session
        logout_url = f"{BASE_URL}/admin/logout"
        logout_resp = session.post(logout_url, allow_redirects=False, timeout=TIMEOUT)
        assert logout_resp.status_code == 302, f"Expected 302 redirect on logout, got {logout_resp.status_code}"
        location = logout_resp.headers.get("Location", "")
        assert "/login" in location, f"Expected redirect to /login after logout, got redirect to {location}"
        
        # Verify session invalidation by accessing an authenticated page after logout
        sekolah_url = f"{BASE_URL}/admin/sekolah"
        post_logout_resp = session.get(sekolah_url, allow_redirects=False, timeout=TIMEOUT)
        # Should be redirected to login page or get authorization failure
        assert post_logout_resp.status_code in (302, 401, 403), \
            f"Expected redirect or auth failure after logout, got {post_logout_resp.status_code}"
        if post_logout_resp.status_code == 302:
            post_logout_location = post_logout_resp.headers.get("Location", "")
            assert "/login" in post_logout_location, f"Expected redirect to /login, got {post_logout_location}"
    finally:
        session.close()

test_post_admin_logout_with_authentication()