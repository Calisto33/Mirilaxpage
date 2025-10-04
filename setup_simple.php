<?php
// setup_simple.php - Simplified database setup

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Setup</h1>";

// Database credentials - EDIT THESE
$host = 'localhost';
$user = 'root';
$pass = '';  // Your MySQL password (empty for XAMPP default)
$dbname = 'mirilax_db';

// Connect
echo "<p>Connecting to database...</p>";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("<p style='color:red;'>❌ Connection failed: " . $conn->connect_error . "</p>");
}

echo "<p style='color:green;'>✅ Connected successfully!</p>";

// Create table
$sql = "CREATE TABLE IF NOT EXISTS demo_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    institution VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    interest VARCHAR(100) NOT NULL,
    message TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    status ENUM('new', 'contacted', 'scheduled', 'completed', 'cancelled') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green;'><strong>✅ Table 'demo_requests' created successfully!</strong></p>";
} else {
    echo "<p style='color:red;'>❌ Error creating table: " . $conn->error . "</p>";
}

$conn->close();
?>