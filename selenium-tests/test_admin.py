# test_admin.py
import unittest
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
from base_test import BaseTest
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, STUDENT_EMAIL

class TestAdmin(BaseTest):

    def setUp(self):
        super().setUp()
        self.login(ADMIN_EMAIL, ADMIN_PASSWORD)

    # S3: Dashboard admin tampil dengan statistik
    def test_01_dashboard_admin_tampil(self):
        self.driver.get(f"{BASE_URL}/admin/dashboard")
        self.assertIn("/admin/dashboard", self.driver.current_url)

    # S3: Admin bisa melihat daftar laporan
    def test_02_admin_melihat_daftar_laporan(self):
        self.driver.get(f"{BASE_URL}/admin/dashboard")
        table = self.driver.find_elements(By.CSS_SELECTOR, "table")
        self.assertTrue(len(table) > 0)

    # S3: Pengguna biasa tidak bisa akses admin
    def test_03_student_tidak_bisa_akses_admin(self):
        self.driver.delete_all_cookies()
        self.login(STUDENT_EMAIL, "password123")
        self.driver.get(f"{BASE_URL}/admin/dashboard")
        self.assertNotIn("/admin/dashboard", self.driver.current_url)

if __name__ == "__main__":
    unittest.main()
