<?php
include 'connection.php';
if (isset($conn) && $conn instanceof mysqli) {
    if ($conn->connect_error) {
        echo "CONNECT_ERR: " . $conn->connect_error . PHP_EOL;
    } else {
        echo "CONNECTED to DB '" . htmlspecialchars($conn->query("select database() as db")->fetch_object()->db) . "'" . PHP_EOL;
    }
} else {
    echo "NO_CONN" . PHP_EOL;
}
?>
