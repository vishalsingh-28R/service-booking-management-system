<?php
declare(strict_types=1);

/*
 * Service Booking and Management System
 * Local development configuration for XAMPP.
 * Create the database with database.sql before switching APP_STORAGE to mysql.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

const APP_NAME = 'ServiceHub';
const APP_ROOT = __DIR__ . '/..';
const APP_BASE_URL = ''; // Keep empty when the project folder is directly under htdocs.
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'service_booking_db';
const DB_USER = 'root';
const DB_PASS = '';

// auto = use MySQL when the PDO MySQL driver and database are available; otherwise use local JSON demo storage.
// Set APP_STORAGE=mysql to require MySQL, or APP_STORAGE=json to force local demo storage.
