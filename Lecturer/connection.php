<?php
$server = 'localhost:3306';
$username = 'root';
$password = 'Atish@2234';
$database = 'student_management_system';

// Attempt to include root connection logic if available
if (file_exists(__DIR__ . '/../../connection.php')) {
    include_once __DIR__ . '/../../connection.php';
    if (isset($conn) && $conn instanceof mysqli) {
        return;
    }
}

// fallback: create connection here
$conn = new mysqli($server, $username, $password, $database);
if ($conn->connect_error) {
    die('Lecturer DB connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
