<?php
// export_requests.php - Export demo requests to CSV

require_once 'config.php';

// Simple authentication
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    die('Unauthorized access');
}

$conn = getDBConnection();

if (!$conn) {
    die('Database connection failed');
}

// Get filter parameters
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Build query
$sql = "SELECT * FROM demo_requests WHERE 1=1";

if ($status !== 'all') {
    $sql .= " AND status = '" . $conn->real_escape_string($status) . "'";
}

if (!empty($start_date)) {
    $sql .= " AND created_at >= '" . $conn->real_escape_string($start_date) . " 00:00:00'";
}

if (!empty($end_date)) {
    $sql .= " AND created_at <= '" . $conn->real_escape_string($end_date) . " 23:59:59'";
}

$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);

// Set headers for CSV download
$filename = 'mirilax_demo_requests_' . date('Y-m-d_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Create file pointer connected to output stream
$output = fopen('php://output', 'w');

// Add BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Output column headers
$headers = [
    'ID',
    'Date Created',
    'Full Name',
    'Email',
    'Phone',
    'Institution',
    'Role',
    'Location',
    'Product Interest',
    'Message',
    'Status',
    'IP Address',
    'Last Updated'
];
fputcsv($output, $headers);

// Output data rows
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data = [
            $row['id'],
            date('Y-m-d H:i:s', strtotime($row['created_at'])),
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['institution'],
            $row['role'],
            $row['location'],
            $row['interest'],
            $row['message'],
            ucfirst($row['status']),
            $row['ip_address'],
            date('Y-m-d H:i:s', strtotime($row['updated_at']))
        ];
        fputcsv($output, $data);
    }
} else {
    // No data found
    fputcsv($output, ['No demo requests found matching the criteria']);
}

fclose($output);
$conn->close();
exit();
?>