<?php
// One-off script: alter table to add student_id if missing, then update testuser profile
require_once __DIR__ . '/../connection.php';

$errors = [];
// check if column student_id exists
$check = $conn->query("SHOW COLUMNS FROM login_tbl LIKE 'student_id'");
if ($check && $check->num_rows === 0) {
    if (!$conn->query("ALTER TABLE login_tbl ADD COLUMN student_id VARCHAR(100) DEFAULT NULL")) {
        $errors[] = 'Failed to add student_id column: ' . $conn->error;
    }
}

// Now update testuser values
$studentValues = [
    'student_name' => 'Test Student',
    'student_id' => '22345',
    'course' => 'MCA',
    'batch_number' => 'B001',
    'gender' => 'Male',
    'dob' => '2004-03-22',
    'nic' => '1200',
    'email' => 'atishbodke127@gmail.com',
    'contact' => '7709038073',
    'awarding_uni' => 'SPPU',
    'uni_number' => '2234',
    // use `lec` column for Education Center as view_profile displays `lec` for that
    'lec' => '2000'
];

$setParts = [];
$params = [];
$types = '';
foreach ($studentValues as $col => $val) {
    $setParts[] = "`$col` = ?";
    $params[] = $val;
    $types .= 's';
}
$setSql = implode(', ', $setParts);
$sql = "UPDATE login_tbl SET $setSql WHERE username = ?";
$params[] = 'testuser';
$types .= 's';

$stmt = $conn->prepare($sql);
if (!$stmt) {
    $errors[] = 'Prepare failed: ' . $conn->error;
} else {
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        $errors[] = 'Execute failed: ' . $stmt->error;
    }
    $stmt->close();
}

if (!empty($errors)) {
    echo "Errors:\n" . implode("\n", $errors) . "\n";
    exit(1);
}

// Success: show updated row
$res = $conn->query("SELECT username, student_name, student_id, course, batch_number, gender, dob, nic, email, contact, awarding_uni, uni_number, lec FROM login_tbl WHERE username = 'testuser'");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo "Updated profile for testuser:\n";
    print_r($row);
} else {
    echo "Failed to fetch updated row: " . $conn->error . "\n";
}

$conn->close();
?>