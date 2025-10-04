<?php
// test_connection.php - Test database connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Testing Database Connection</h1>";

// Database credentials
$host = 'localhost';
$user = 'root';  // Change if needed
$pass = '';      // Change if you have a password
$dbname = 'mirilax_db';

echo "<p>Attempting to connect to database...</p>";
echo "<p>Host: $host</p>";
echo "<p>User: $user</p>";
echo "<p>Database: $dbname</p>";

// Try to connect
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("<p style='color:red;'><strong>❌ Connection failed:</strong> " . $conn->connect_error . "</p>");
}

echo "<p style='color:green;'><strong>✅ Connected successfully!</strong></p>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>MySQL Version: " . $conn->server_info . "</p>";

$conn->close();
?>