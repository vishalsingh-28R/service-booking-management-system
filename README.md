# Service Booking and Management System

A PHP/MySQL web application developed as an industrial-training project. The interface uses HTML5,CSS3,JavaScript,Bootstrap and jQuery. The backend is PHP 8+ with PDO and MySQL.

## Requirements
- Windows with XAMPP (Apache,PHP and MySQL)
- PHP 8.0 or later with PDO MySQL enabled
- MySQL / MariaDB
- A current browser (Chrome,Edge or Firefox)

## Installation in XAMPP
1. Copy the `service_booking_project` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`. It creates the `service_booking_db` database and the required tables.
5. Check the database settings in `config/config.php`. The default XAMPP settings are host `127.0.0.1`,user `root`,blank password and database `service_booking_db`.
6. Open `http://localhost/service_booking_project/` in your browser.

## Demo accounts
- Administrator: `admin@servicehub.local` / `Admin@123`
- Customer: `vishal@example.com` / `Vishal@123`

The administrator can create categories and providers,review bookings and update booking status. A customer can browse services,request a booking and review profile and booking history.

## Notes
- Change demo credentials before using the project outside a classroom demonstration.
- Demo contact numbers and provider records are sample data. Replace them with real records only with permission.
- Bootstrap and jQuery are loaded from public CDNs; the main layout and interactions also include local CSS/JavaScript.
- An optional JSON demo-storage fallback is used only when a MySQL driver/database is unavailable. With the PDO MySQL driver and imported database enabled,the application uses MySQL.
