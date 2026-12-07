CREATE DATABASE IF NOT EXISTS kickbook_cirebon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kickbook_cirebon;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS payment_transactions;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS fields;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE admins (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE fields (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, area VARCHAR(120) NOT NULL,
 description TEXT, price_per_hour INT UNSIGNED NOT NULL, is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE bookings (
 id INT AUTO_INCREMENT PRIMARY KEY, booking_code VARCHAR(30) NOT NULL UNIQUE,
 field_id INT NOT NULL, customer_name VARCHAR(120) NOT NULL, phone VARCHAR(25) NOT NULL,
 email VARCHAR(150) NULL, booking_date DATE NOT NULL, start_time TIME NOT NULL,
 duration TINYINT UNSIGNED NOT NULL, total_price INT UNSIGNED NOT NULL,
 dp_amount INT UNSIGNED NOT NULL, paid_amount INT UNSIGNED NOT NULL DEFAULT 0,
 booking_source ENUM('online','offline') NOT NULL DEFAULT 'online',
 payment_status ENUM('waiting_dp','dp_pending_verification','dp_paid','paid','expired','forfeited') NOT NULL DEFAULT 'waiting_dp',
 status ENUM('pending_payment','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending_payment',
 dp_deadline DATETIME NULL, cancellation_note VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_field FOREIGN KEY (field_id) REFERENCES fields(id),
 INDEX idx_schedule(field_id,booking_date,status)
);
CREATE TABLE payment_transactions (
 id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL,
 payment_type ENUM('dp','balance') NOT NULL,
 method ENUM('transfer','cash') NOT NULL,
 amount INT UNSIGNED NOT NULL,
 payment_status ENUM('pending','verified','rejected','forfeited') NOT NULL DEFAULT 'pending',
 proof_path VARCHAR(255) NULL, reference_note VARCHAR(255) NULL,
 verified_by INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 verified_at DATETIME NULL,
 CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
 CONSTRAINT fk_payment_admin FOREIGN KEY (verified_by) REFERENCES admins(id)
);

INSERT INTO fields (name,area,description,price_per_hour,is_active) VALUES
('Kick Arena','Kesambi','Lapangan mini soccer sintetis dengan area bermain nyaman.',250000,1),
('Cirebon Soccer Park','Kejaksan','Lapangan untuk latihan dan pertandingan persahabatan.',275000,1),
('Green Turf Mini Soccer','Harjamukti','Fasilitas olahraga untuk bermain bersama teman dan komunitas.',225000,1),
('Urban Football Field','Sumber','Lapangan mini soccer dengan suasana terbuka.',250000,1);
-- Akun demo: admin / password
INSERT INTO admins (name,username,password_hash) VALUES
('Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
