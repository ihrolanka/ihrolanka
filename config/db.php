<?php
// Database configuration with environment variable support for cloud/live hosting
$servername = getenv('DB_HOST') ?: "localhost";
$username   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : "");
$dbname     = getenv('DB_NAME') ?: "hro_db";
$port       = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;

// Support cloud connection strings (e.g. Railway, Render, Heroku)
$databaseUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL');
if ($databaseUrl) {
    $dbParts = parse_url($databaseUrl);
    if ($dbParts && isset($dbParts['host'])) {
        $servername = $dbParts['host'];
        $username   = $dbParts['user'] ?? $username;
        $password   = $dbParts['pass'] ?? $password;
        $dbname     = ltrim($dbParts['path'] ?? '', '/') ?: $dbname;
        $port       = $dbParts['port'] ?? $port;
    }
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    // If running in an API context, return JSON
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
        header("Content-Type: application/json; charset=UTF-8");
        die(json_encode(["success" => false, "message" => "Database connection error: " . $conn->connect_error]));
    }
    die("Database Connection Error: " . $conn->connect_error);
}

// Set charset to utf8mb4 for Sinhala and Tamil unicode text
$conn->set_charset("utf8mb4");
?>