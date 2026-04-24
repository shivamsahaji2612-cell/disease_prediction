<?php
/**
 * Database Installer - Run this once to set up the database
 * Reads credentials from .env file
 */

require_once __DIR__ . '/config/env.php';

$host = env('DB_HOST', 'localhost');
$port = env('DB_PORT', '3306');
$user = env('DB_USER', 'root');
$pass = env('DB_PASS', '');
$dbName = env('DB_NAME', 'disease_prediction');

echo "<h2>Disease Prediction System - Database Setup</h2>";
echo "<p>Reading configuration from <code>.env</code> file...</p>";
echo "<p>Host: <code>$host</code> | User: <code>$user</code> | Database: <code>$dbName</code></p><hr>";

// Connect without database first
$conn = new mysqli($host, $user, $pass, '', $port);
if ($conn->connect_error) {
    die("<p style='color:red;'>❌ Connection failed: " . $conn->connect_error . "</p>");
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "<p>✅ Database '<strong>$dbName</strong>' created/verified.</p>";

// Select database
$conn->select_db($dbName);

// Create users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "<p>✅ Table '<strong>users</strong>' created/verified.</p>";

// Create reports table
$conn->query("CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    symptoms TEXT NOT NULL,
    result VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "<p>✅ Table '<strong>reports</strong>' created/verified.</p>";

echo "<hr><p style='color: green; font-weight: bold;'>🎉 Database setup complete!</p>";
echo "<p><a href='index.php'>→ Go to Homepage</a></p>";

$conn->close();
?>
