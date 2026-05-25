import requests

BASE_URL = "http://localhost:8000"

def test_post_admin_logout_without_authentication():
    url = f"{BASE_URL}/admin/logout"
    try:
        response = requests.post(url, timeout=30, allow_redirects=False)
    except requests.RequestException as e:
        assert False, f"Request failed: {e}"

    # The test expects authorization failure or redirect to /login
    # So acceptable statuses:
    # - 401 Unauthorized
    # - 403 Forbidden
    # - 419 CSRF or session timeout (Laravel specific)
    # - 302 Redirect to /login
    if response.status_code == 302:
        location = response.headers.get("Location", "")
        assert "/login" in location, f"Expected redirect to '/login', got redirect to '{location}'"
    else:
        assert response.status_code in [401, 403, 419], f"Expected status 401, 403, 419, or 302, got {response.status_code}"

test_post_admin_logout_without_authentication()