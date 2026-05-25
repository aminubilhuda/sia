import requests
from requests.auth import HTTPBasicAuth

def test_get_sekolah_list_with_authentication():
    base_url = "http://localhost:8000"
    url = f"{base_url}/admin/sekolah"
    auth = HTTPBasicAuth("admin@siakad.sch.id", "password")
    headers = {
        "Accept": "text/html"
    }
    try:
        response = requests.get(url, auth=auth, headers=headers, timeout=30)
    except requests.RequestException as e:
        assert False, f"Request failed: {e}"

    assert response.status_code == 200, f"Expected status code 200, got {response.status_code}"
    content_type = response.headers.get("Content-Type", "")
    assert "text/html" in content_type, f"Expected 'text/html' in Content-Type, got {content_type}"
    assert len(response.text) > 0, "Response content is empty"

test_get_sekolah_list_with_authentication()