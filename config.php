<?php
/*
 * Database configuration + session bootstrap.
 * Included at the top of every page.
 */
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'bus_pass_system';
$DB_USER = 'root';
$DB_PASS = '';      // default XAMPP MySQL password is empty

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed. Make sure XAMPP's MySQL is running and the "
        . "'bus_pass_system' database has been imported. (" . $e->getMessage() . ")");
}

// Base URL of the project folder inside htdocs, e.g. /bus-pass-system
define('BASE_URL', '/bus-pass-system');
