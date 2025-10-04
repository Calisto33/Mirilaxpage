<?php
// setup_database.php - Run this file ONCE to create the database table
// After successful setup, you can delete this file for security

require_once 'config.php';

$conn = getDBConnection();

if (!$conn) {
    die("❌ Failed to connect to database. Please check your config.php settings.\n\nMake sure you have:\n- Created the database\n- Updated DB_HOST, DB_USER, DB_PASS, and DB_NAME in config.php");
}

// SQL to create demo_requests table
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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Database Setup - Mirilax</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 800px;
                margin: 50px auto;
                padding: 20px;
                background: #f6f8fb;
            }
            .success {
                background: #d1fae5;
                border-left: 4px solid #10b981;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
            }
            .success h1 {
                color: #065f46;
                margin: 0 0 10px 0;
            }
            .info-box {
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                margin-bottom: 20px;
            }
            .info-box h2 {
                color: #2563eb;
                margin-top: 0;
            }
            .info-box ul {
                line-height: 1.8;
                color: #374151;
            }
            .warning {
                background: #fef3c7;
                border-left: 4px solid #f59e0b;
                padding: 15px;
                border-radius: 8px;
                margin-top: 20px;
            }
            .warning strong {
                color: #92400e;
            }
            code {
                background: #f3f4f6;
                padding: 2px 6px;
                border-radius: 4px;
                font-family: monospace;
            }
            .btn {
                display: inline-block;
                padding: 12px 24px;
                background: #2563eb;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                margin-top: 15px;
            }
            .btn:hover {
                background: #1d4ed8;
            }
        </style>
    </head>
    <body>
        <div class='success'>
            <h1>✅ Database Setup Successful!</h1>
            <p>The table 'demo_requests' has been created successfully in your database.</p>
        </div>
        
        <div class='info-box'>
            <h2>📊 Table Structure Created</h2>
            <ul>
                <li><strong>id</strong> - Auto-increment primary key</li>
                <li><strong>name</strong> - Full name of requester</li>
                <li><strong>email</strong> - Email address</li>
                <li><strong>phone</strong> - Phone number</li>
                <li><strong>institution</strong> - School/Institution name</li>
                <li><strong>role</strong> - User's role (Admin, Teacher, etc.)</li>
                <li><strong>location</strong> - City/Location</li>
                <li><strong>interest</strong> - Product category of interest</li>
                <li><strong>message</strong> - Additional notes (optional)</li>
                <li><strong>status</strong> - Request status (new/contacted/scheduled/completed/cancelled)</li>
                <li><strong>ip_address</strong> - Submitter's IP address</li>
                <li><strong>user_agent</strong> - Browser information</li>
                <li><strong>created_at</strong> - Submission timestamp</li>
                <li><strong>updated_at</strong> - Last update timestamp</li>
            </ul>
        </div>
        
        <div class='info-box'>
            <h2>🎯 Next Steps</h2>
            <ol style='line-height: 2;'>
                <li>Test your form by visiting <code>test_demo_form.html</code></li>
                <li>Submit a test request to verify everything works</li>
                <li>Check your email for notifications</li>
                <li>Access admin dashboard at <code>view_requests.php</code></li>
                <li><strong>Delete or rename this file (setup_database.php)</strong> for security</li>
            </ol>
            
            <a href='test_demo_form.html' class='btn'>Test Form Now →</a>
            <a href='view_requests.php' class='btn' style='background:#10b981'>View Admin Dashboard →</a>
        </div>
        
        <div class='warning'>
            <strong>⚠️ Important Security Note:</strong><br>
            For security reasons, please delete or rename <code>setup_database.php</code> after successful setup. 
            This file should only be run once during initial installation.
        </div>
    </body>
    </html>";
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Database Setup Error - Mirilax</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 800px;
                margin: 50px auto;
                padding: 20px;
                background: #f6f8fb;
            }
            .error {
                background: #fee2e2;
                border-left: 4px solid #ef4444;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
            }
            .error h1 {
                color: #991b1b;
                margin: 0 0 10px 0;
            }
            .info-box {
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            code {
                background: #f3f4f6;
                padding: 2px 6px;
                border-radius: 4px;
                font-family: monospace;
                display: block;
                margin: 10px 0;
                padding: 10px;
                overflow-x: auto;
            }
        </style>
    </head>
    <body>
        <div class='error'>
            <h1>❌ Database Setup Failed</h1>
            <p>There was an error creating the database table.</p>
        </div>
        
        <div class='info-box'>
            <h2>Error Details:</h2>
            <code>" . $conn->error . "</code>
            
            <h2>Troubleshooting Steps:</h2>
            <ol style='line-height: 2;'>
                <li>Check that the database exists and you have the correct name in <code>config.php</code></li>
                <li>Verify the database user has CREATE TABLE permissions</li>
                <li>Make sure MySQL/MariaDB service is running</li>
                <li>Check the database credentials in <code>config.php</code></li>
                <li>Review MySQL error logs for more details</li>
            </ol>
            
            <h2>Need Help?</h2>
            <p>If you continue to have issues:</p>
            <ul>
                <li>Check your hosting control panel for database settings</li>
                <li>Contact your hosting support for database permissions</li>
                <li>Verify PHP version is 7.4 or higher</li>
            </ul>
        </div>
    </body>
    </html>";
}

$conn->close();
?>