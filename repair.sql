CREATE DATABASE IF NOT EXISTS repair_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE repair_db;

DROP TABLE IF EXISTS repairs;
CREATE TABLE repairs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  device VARCHAR(50) NOT NULL,
  problem TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  requested_date DATE NOT NULL,
  requested_time TIME NOT NULL,
  delivery_method ENUM('นำมาที่ร้าน','ให้ช่างไปรับ') DEFAULT 'นำมาที่ร้าน',
  price_offer DECIMAL(10,2) DEFAULT 0,
  approved ENUM('ยังไม่อนุมัติ','อนุมัติ','ไม่อนุมัติ') DEFAULT 'ยังไม่อนุมัติ',
  status ENUM('รออนุมัติราคาซ่อม','รอซ่อม','กำลังซ่อม','เสร็จสิ้น','ยกเลิก') DEFAULT 'รออนุมัติราคาซ่อม',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
