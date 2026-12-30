-- Service Booking and Management System
-- Import this file in phpMyAdmin after creating/selecting the database.
CREATE DATABASE IF NOT EXISTS service_booking_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE service_booking_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS service_providers;
DROP TABLE IF EXISTS service_categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE service_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(500) NULL,
  icon VARCHAR(80) NOT NULL DEFAULT 'fa-screwdriver-wrench',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE service_providers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  experience_years TINYINT UNSIGNED NOT NULL DEFAULT 0,
  service_area VARCHAR(180) NOT NULL,
  bio VARCHAR(500) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_provider_category FOREIGN KEY (category_id) REFERENCES service_categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_provider_category (category_id),
  INDEX idx_provider_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  provider_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  scheduled_date DATE NOT NULL,
  scheduled_time TIME NOT NULL,
  address VARCHAR(500) NOT NULL,
  description TEXT NOT NULL,
  status ENUM('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_booking_provider FOREIGN KEY (provider_id) REFERENCES service_providers(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_booking_category FOREIGN KEY (category_id) REFERENCES service_categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_booking_user (user_id),
  INDEX idx_booking_provider (provider_id),
  INDEX idx_booking_date (scheduled_date),
  INDEX idx_booking_status (status)
) ENGINE=InnoDB;

-- Demo seed records. Change the demo passwords after installation.
-- Password hashes are generated using PHP password_hash() and can be reset from the application.
INSERT INTO users (id,name,email,phone,password,role) VALUES
(1,'Vishal Singh','vishal@example.com','9876543210','$2y$12$DA8rRH0iGgA6HSghPMb0buTQbEj10XJpsfIoWNIbEMM4hwHHbf7bS','customer'),
(2,'ServiceHub Administrator','admin@servicehub.local','9876500000','$2y$12$ebIPw2pHXgjl8pfbpENFLOnJ.ybbrHcAaOS4ht3GmuDg4wVnk3W.y','admin');

INSERT INTO service_categories (id,name,description,icon) VALUES
(1,'Plumbing','Leak repairs,taps,pipes and bathroom fittings.','fa-faucet'),
(2,'Electrical','Switches,wiring,lights and electrical repairs.','fa-bolt'),
(3,'AC Repair','Air-conditioner servicing and cooling support.','fa-snowflake'),
(4,'Carpentry','Furniture repair,doors and woodwork.','fa-hammer'),
(5,'Appliance Repair','Washing machine,refrigerator and appliance support.','fa-toolbox');

INSERT INTO service_providers (id,name,email,phone,category_id,experience_years,service_area,bio,is_active) VALUES
(1,'Aman Sharma','aman.provider@example.com','9876501101',1,6,'Gurdaspur City','Experienced plumber for household repairs and fittings.',1),
(2,'Rohit Kumar','rohit.provider@example.com','9876501102',2,5,'Gurdaspur and nearby areas','Electrical maintenance and installation specialist.',1),
(3,'Manpreet Singh','manpreet.provider@example.com','9876501103',3,8,'Gurdaspur City','AC servicing,installation and seasonal maintenance.',1),
(4,'Sahil Verma','sahil.provider@example.com','9876501104',4,4,'Gurdaspur City','Furniture,door and cabinet repair work.',1),
(5,'Karan Gill','karan.provider@example.com','9876501105',5,7,'Gurdaspur and nearby areas','Home appliance inspection and repair support.',1);

INSERT INTO bookings (id,user_id,provider_id,category_id,scheduled_date,scheduled_time,address,description,status) VALUES
(1,1,1,1,CURRENT_DATE + INTERVAL 2 DAY,'10:00:00','Model Town,Gurdaspur,Punjab','Kitchen sink tap is leaking.','Confirmed'),
(2,1,3,3,CURRENT_DATE + INTERVAL 4 DAY,'15:00:00','Model Town,Gurdaspur,Punjab','Routine split AC servicing.','Pending');
