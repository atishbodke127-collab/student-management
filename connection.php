<?php
$server = 'localhost:3306';
$username = 'root';
$password = 'Atish@2234';
$database = 'student_management_system';

// Helper: import SQL file via multi_query
function import_sql_file($mysqli, $filepath) {
    if (!file_exists($filepath)) {
        return ['ok' => false, 'error' => 'SQL file not found: ' . $filepath];
    }
    $sql = file_get_contents($filepath);
    if ($sql === false) {
        return ['ok' => false, 'error' => 'Unable to read SQL file'];
    }
    // Run as multi_query
    if (!$mysqli->multi_query($sql)) {
        return ['ok' => false, 'error' => $mysqli->error];
    }
    // flush multi queries
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
    return ['ok' => true];
}

// Ensure mysqli does not throw exceptions for constructor errors in this file
mysqli_report(MYSQLI_REPORT_OFF);

// parse host and optional port
$host = $server;
$port = null;
if (strpos($server, ':') !== false) {
    list($hostPart, $portPart) = explode(':', $server, 2);
    $host = $hostPart;
    $port = intval($portPart) ?: null;
}

// connect without selecting a database first
$adminConn = @new mysqli($host, $username, $password, '', $port);
if ($adminConn->connect_error) {
    die('Database connection failed: ' . $adminConn->connect_error);
}

// Check if database exists
$dbExists = false;
$res = $adminConn->query("SHOW DATABASES LIKE '" . $adminConn->real_escape_string($database) . "'");
if ($res && $res->num_rows > 0) {
    $dbExists = true;
}

if (!$dbExists) {
    // attempt to import schema and seed
    $sqlFile = __DIR__ . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'schema_and_seed.sql';
    $import = import_sql_file($adminConn, $sqlFile);
    if (!$import['ok']) {
        die('Failed to initialize database: ' . $import['error']);
    }
}

$adminConn->close();

// reconnect to the application database
$conn = @new mysqli($host, $username, $password, $database, $port);
if ($conn->connect_error) {
    die('Connection failed after import: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
