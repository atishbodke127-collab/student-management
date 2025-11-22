<?php
$url = 'http://localhost:8001/admin/login.php';
$response = @file_get_contents($url);
if ($response === false) {
    $err = error_get_last();
    echo "ERROR: " . ($err['message'] ?? 'unknown') . "\n";
} else {
    echo substr($response,0,1000);
}
?>