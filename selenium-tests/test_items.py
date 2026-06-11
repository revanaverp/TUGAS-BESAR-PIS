# test_items.py
import unittest
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.support.ui import Select
from base_test import BaseTest
from config import BASE_URL, STUDENT_EMAIL, STUDENT_PASSWORD

class TestItems(BaseTest):

    def setUp(self):
        super().setUp()
        self.login(STUDENT_EMAIL, STUDENT_PASSWORD)

    # S2 -> S4: Form buat laporan tampil
    def test_01_form_buat_laporan_tampil(self):
        self.driver.get(f"{BASE_URL}/items/create")
        self.assertTrue(
            self.driver.find_element(By.CSS_SELECTOR, "form").is_displayed()
        )

    # S4: Semua field wajib tersedia di form
    def test_02_semua_field_form_tersedia(self):
        self.driver.get(f"{BASE_URL}/items/create")
        time.sleep(1)
        self.assertTrue(self.driver.find_element(By.NAME, "title").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "category").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "type").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "date_event").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "location").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "description").is_displayed())
        self.assertTrue(self.driver.find_element(By.NAME, "contact_info").is_displayed())

if __name__ == "__main__":
    unittest.main()
