
# TestSprite AI Testing Report(MCP)

---

## 1️⃣ Document Metadata
- **Project Name:** sia
- **Date:** 2026-05-24
- **Prepared by:** TestSprite AI Team

---

## 2️⃣ Requirement Validation Summary

#### Test TC001 get login form
- **Test Code:** [TC001_get_login_form.py](./TC001_get_login_form.py)
- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/a4b341c7-9d0c-4e7a-88df-886b6216fa84
- **Status:** ✅ Passed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC002 post login with valid credentials
- **Test Code:** [TC002_post_login_with_valid_credentials.py](./TC002_post_login_with_valid_credentials.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 27, in <module>
  File "<string>", line 18, in test_post_login_with_valid_credentials
AssertionError: Expected status code 302 but got 419

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/f8e18e9d-043c-47a2-b5f2-5685c986b20f
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC003 post login with invalid credentials
- **Test Code:** [TC003_post_login_with_invalid_credentials.py](./TC003_post_login_with_invalid_credentials.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 2, in <module>
ModuleNotFoundError: No module named 'bs4'

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/8ca5e6f9-7c08-4706-a182-2162513ba492
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC004 post admin logout with authentication
- **Test Code:** [TC004_post_admin_logout_with_authentication.py](./TC004_post_admin_logout_with_authentication.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 51, in <module>
  File "<string>", line 35, in test_post_admin_logout_with_authentication
AssertionError: Expected 302 redirect on logout, got 419

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/7047ff37-2d9b-482f-be8a-ce6d74201ae0
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC005 post admin logout without authentication
- **Test Code:** [TC005_post_admin_logout_without_authentication.py](./TC005_post_admin_logout_without_authentication.py)
- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/68e93fe6-9bdb-4a68-b66c-52cd721e8457
- **Status:** ✅ Passed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC006 get sekolah list with authentication
- **Test Code:** [TC006_get_sekolah_list_with_authentication.py](./TC006_get_sekolah_list_with_authentication.py)
- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/e60aa7a8-bd47-401a-9983-6b66091f4153
- **Status:** ✅ Passed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC007 post create sekolah with valid data
- **Test Code:** [TC007_post_create_sekolah_with_valid_data.py](./TC007_post_create_sekolah_with_valid_data.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 76, in <module>
  File "<string>", line 44, in test_post_create_sekolah_with_valid_data
AssertionError: Expected 302 after login, got 419

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/6ed95c83-8053-4901-85bf-666458043caa
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC008 post create sekolah with missing required fields
- **Test Code:** [TC008_post_create_sekolah_with_missing_required_fields.py](./TC008_post_create_sekolah_with_missing_required_fields.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 65, in <module>
  File "<string>", line 53, in test_post_create_sekolah_missing_required_fields
AssertionError: Unexpected redirect (302) for missing required fields, response: 302

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/3f9af1cb-4d38-4f05-b091-24e735551c5c
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC009 put update sekolah with valid data
- **Test Code:** [TC009_put_update_sekolah_with_valid_data.py](./TC009_put_update_sekolah_with_valid_data.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 2, in <module>
ModuleNotFoundError: No module named 'bs4'

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/2b5967bf-5567-48aa-b86e-fc34299b37d8
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---

#### Test TC010 delete sekolah record
- **Test Code:** [TC010_delete_sekolah_record.py](./TC010_delete_sekolah_record.py)
- **Test Error:** Traceback (most recent call last):
  File "/var/task/handler.py", line 258, in run_with_retry
    exec(code, exec_env)
  File "<string>", line 2, in <module>
ModuleNotFoundError: No module named 'bs4'

- **Test Visualization and Result:** https://www.testsprite.com/dashboard/mcp/tests/393867dc-cef2-4918-85b0-3c77a64e0c2b/70e470e9-c22b-403d-afb6-13c44e36e24f
- **Status:** ❌ Failed
- **Analysis / Findings:** {{TODO:AI_ANALYSIS}}.
---


## 3️⃣ Coverage & Matching Metrics

- **30.00** of tests passed

| Requirement        | Total Tests | ✅ Passed | ❌ Failed  |
|--------------------|-------------|-----------|------------|
| ...                | ...         | ...       | ...        |
---


## 4️⃣ Key Gaps / Risks
{AI_GNERATED_KET_GAPS_AND_RISKS}
---