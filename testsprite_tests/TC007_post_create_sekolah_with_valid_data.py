import requests

base_url = "http://localhost:8000"
login_email = "admin@siakad.sch.id"
login_password = "password"
timeout = 30

def get_csrf_token(session, url):
    response = session.get(url, timeout=timeout)
    response.raise_for_status()
    csrf_token = None
    if 'XSRF-TOKEN' in session.cookies:
        csrf_token = session.cookies['XSRF-TOKEN']
    else:
        import re
        match = re.search(r'name="_token" value="([^"]+)"', response.text)
        if match:
            csrf_token = match.group(1)
    assert csrf_token, "CSRF token not found"
    return csrf_token

def test_post_create_sekolah_with_valid_data():
    session = requests.Session()

    sekolah_data = {
        "npsn": "12345678",
        "nama_sekolah": "Sekolah Menengah Atas Example",
        "alamat": "Jl. Pendidikan No. 123",
        "telepon": "0211234567",
        "email": "info@example.sch.id",
        "website": "http://example.sch.id"
    }

    login_url = f"{base_url}/login"
    csrf_token = get_csrf_token(session, login_url)

    login_payload = {
        "email": login_email,
        "password": login_password,
        "_token": csrf_token
    }

    login_response = session.post(login_url, data=login_payload, timeout=timeout, allow_redirects=False, headers={"X-CSRF-TOKEN": csrf_token})
    assert login_response.status_code == 302, f"Expected 302 after login, got {login_response.status_code}"

    redirect_location = login_response.headers.get('Location')
    if redirect_location:
        _ = session.get(f"{base_url}{redirect_location}", timeout=timeout)

    csrf_token = get_csrf_token(session, f"{base_url}/admin/sekolah/create")

    post_data = dict(sekolah_data)
    post_data["_token"] = csrf_token

    try:
        response = session.post(f"{base_url}/admin/sekolah", data=post_data, timeout=timeout, allow_redirects=False, headers={"X-CSRF-TOKEN": csrf_token})
        assert response.status_code == 302, f"Expected status code 302, got {response.status_code}"
        location = response.headers.get("Location")
        assert location is not None, "Redirect location header missing"

        list_response = session.get(f"{base_url}/admin/sekolah", timeout=timeout)
        assert list_response.status_code == 200, f"Expected 200 on sekolah list, got {list_response.status_code}"
        assert sekolah_data["nama_sekolah"] in list_response.text or sekolah_data["npsn"] in list_response.text, "Created sekolah not found in list"
    finally:
        list_response = session.get(f"{base_url}/admin/sekolah", timeout=timeout)
        if list_response.status_code == 200:
            import re
            matches = re.findall(r'/admin/sekolah/(\d+)/edit', list_response.text)
            for sekolah_id in matches:
                edit_response = session.get(f"{base_url}/admin/sekolah/{sekolah_id}/edit", timeout=timeout)
                if edit_response.status_code == 200 and (sekolah_data["nama_sekolah"] in edit_response.text or sekolah_data["npsn"] in edit_response.text):
                    del_response = session.delete(f"{base_url}/admin/sekolah/{sekolah_id}", timeout=timeout, allow_redirects=False, data={'_token': csrf_token}, headers={"X-CSRF-TOKEN": csrf_token})
                    assert del_response.status_code == 302, f"Expected 302 on delete, got {del_response.status_code}"
                    break

test_post_create_sekolah_with_valid_data()
