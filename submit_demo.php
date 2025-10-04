<?php
// submit_demo.php - Handles form submission from frontend
// FIXED VERSION - Removes header conflicts

// Disable any output before JSON
error_reporting(0);
ini_set('display_errors', 0);

// Set headers FIRST, before any output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mirilax_db');
define('ADMIN_EMAIL', 'panganaicalisto@gmail.com');
define('FROM_EMAIL', 'noreply@mirilax.org');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
$required_fields = ['name', 'email', 'phone', 'institution', 'role', 'location', 'interest'];
$errors = [];

foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $errors[] = ucfirst($field) . ' is required';
    }
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
    exit();
}

// Sanitize input data
$name = htmlspecialchars(trim($data['name']), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
$phone = htmlspecialchars(trim($data['phone']), ENT_QUOTES, 'UTF-8');
$institution = htmlspecialchars(trim($data['institution']), ENT_QUOTES, 'UTF-8');
$role = htmlspecialchars(trim($data['role']), ENT_QUOTES, 'UTF-8');
$location = htmlspecialchars(trim($data['location']), ENT_QUOTES, 'UTF-8');
$interest = htmlspecialchars(trim($data['interest']), ENT_QUOTES, 'UTF-8');
$message = isset($data['message']) ? htmlspecialchars(trim($data['message']), ENT_QUOTES, 'UTF-8') : '';

// Validate email
if (!$email) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit();
}

// Get client info
$ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

// Connect to database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed");
    }
    
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO demo_requests (name, email, phone, institution, role, location, interest, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement");
    }
    
    $stmt->bind_param("ssssssssss", $name, $email, $phone, $institution, $role, $location, $interest, $message, $ip_address, $user_agent);
    
    // Execute the statement
    if ($stmt->execute()) {
        $request_id = $stmt->insert_id;
        
        // Try to send emails (won't work on localhost without mail server)
        @mail(ADMIN_EMAIL, "New Demo Request #$request_id", "New request from $name ($email)");
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Demo request submitted successfully',
            'request_id' => $request_id
        ]);
    } else {
        throw new Exception("Failed to save request");
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>