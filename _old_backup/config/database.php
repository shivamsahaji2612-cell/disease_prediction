<?php
/**
 * Database Configuration
 * Disease Prediction System
 * Reads credentials from .env file
 */

require_once __DIR__ . '/env.php';

define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_NAME', env('DB_NAME', 'disease_prediction'));

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    if ($conn->connect_error) {
        if (env('APP_DEBUG', false)) {
            die("Database Connection Failed: " . $conn->connect_error);
        } else {
            die("Database Connection Failed. Please check your configuration.");
        }
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}
