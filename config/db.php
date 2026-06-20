<?php
// config/db.php - Database connection using PDO

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'govmind_ai');
define('DB_USER', 'root');
define('DB_PASS', ''); // default password is empty in most local setups

function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // If connection fails, return null or output simple error
        // Note: For hackathon demo, we fall back to a mock file database or output the error description
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}
