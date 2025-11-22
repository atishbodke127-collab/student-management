<?php
$url = 'http://localhost:8000/admin/login.php';
$data = [
    'username' => 'admin',
    'password' => 'admin123',
    'login' => 'Sign in'
];
$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($data),
        'ignore_errors' => true,
    ],
];
$context  = stream_context_create($options);
$response = file_get_contents($url, false, $context);
// show response headers and first 800 chars of body
echo "--- RESPONSE HEADERS ---\n";
if (isset($http_response_header)) {
    foreach ($http_response_header as $h) {
        echo $h . "\n";
    }
}

echo "\n--- RESPONSE BODY (truncated) ---\n";
echo substr($response, 0, 2000);

?>