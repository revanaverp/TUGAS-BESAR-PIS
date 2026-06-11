# test_login.py
import unittest
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
from base_test import BaseTest
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, STUDENT_EMAIL, STUDENT_PASSWORD

class TestLogin(BaseTest):

    # S0 -> S1: Halaman login tampil
    def test_01_halaman_login_tampil(self):
        self.driver.get(f"{BASE_URL}/login")
        self.assertTrue(
            self.driver.find_element(By.ID, "email").is_displayed()
        )
        self.assertTrue(
            self.driver.find_element(By.ID, "password").is_displayed()
        )

    # S1 -> S2: Login berhasil sebagai student
    def test_02_student_berhasil_login(self):
        self.login(STUDENT_EMAIL, STUDENT_PASSWORD)
        self.assertIn("/dashboard", self.driver.current_url)

    # S1 -> S3: Login berhasil sebagai admin
    def test_03_admin_berhasil_login(self):
        self.login(ADMIN_EMAIL, ADMIN_PASSWORD)
        self.assertIn("/admin/dashboard", self.driver.current_url)

    # S1 -> S6: Login gagal password salah
    def test_04_login_gagal_password_salah(self):
        self.driver.get(f"{BASE_URL}/login")
        time.sleep(2)
        self.driver.find_element(By.ID, "email").send_keys(STUDENT_EMAIL)
        self.driver.find_element(By.ID, "password").send_keys("passwordsalah")
        self.driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()
        time.sleep(2)
        self.assertIn("/login", self.driver.current_url)

    # S2 -> SF: Logout berhasil
    def test_05_logout_berhasil(self):
        self.login(STUDENT_EMAIL, STUDENT_PASSWORD)
        time.sleep(1)
        self.driver.execute_script("""
            document.querySelector('form[action*="logout"]').submit();
        """)
        time.sleep(2)
        self.assertNotIn("/dashboard", self.driver.current_url)

if __name__ == "__main__":
    unittest.main()
