<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Disable strict exception throwing if available
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

// Support Railway native MySQL variables, standard cloud variables, or local XAMPP
$databaseUrl = getenv('MYSQL_URL') ?: (getenv('DATABASE_URL') ?: getenv('MYSQL_PRIVATE_URL'));

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hro_db";
$port       = 3306;

if ($databaseUrl) {
    $dbParts = parse_url($databaseUrl);
    if ($dbParts && isset($dbParts['host'])) {
        $servername = $dbParts['host'];
        $username   = $dbParts['user'] ?? $username;
        $password   = $dbParts['pass'] ?? $password;
        $dbname     = ltrim($dbParts['path'] ?? '', '/') ?: $dbname;
        $port       = isset($dbParts['port']) ? (int)$dbParts['port'] : $port;
    }
} else {
    // Check Railway native individual variables first, then standard DB_*
    $servername = getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: "localhost");
    $username   = getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: "root");
    $password   = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : (getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : ""));
    $dbname     = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: "hro_db");
    $port       = getenv('MYSQLPORT') ? (int)getenv('MYSQLPORT') : (getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306);
}

// Suppress uncaught exception and attempt connection
try {
    if (class_exists('mysqli')) {
        $conn = @new mysqli($servername, $username, $password, $dbname, $port);
    } else {
        $conn = null;
        $dbError = "PHP mysqli extension is not enabled in this server environment.";
    }
} catch (Throwable $e) {
    $conn = null;
    $dbError = $e->getMessage();
}

// Check connection
if (!$conn || $conn->connect_error) {
    $err = $conn ? $conn->connect_error : ($dbError ?? "Unknown error");
    
    // In API request return JSON
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode([
            "success" => false, 
            "message" => "Database Connection Failed: " . $err,
            "hint" => "In Railway: Go to your app service -> Variables -> Add MYSQL_URL reference."
        ]);
        exit;
    }

    // In web request show friendly diagnostic page instead of HTTP 500 error
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Database Connection Required - IHROL</title>
        <style>
            body { background: #0f172a; color: #f8fafc; font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
            .card { background: #1e293b; border: 1px solid rgba(249,115,22,0.4); border-radius: 16px; padding: 35px; max-width: 650px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
            h2 { color: #f97316; margin-top: 0; }
            code { background: #0f172a; padding: 3px 8px; border-radius: 4px; color: #38bdf8; font-family: monospace; }
            .btn { display: inline-block; padding: 10px 20px; background: #f97316; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 15px; }
            ol { line-height: 1.8; color: #cbd5e1; }
        </style>
    </head>
    <body>
        <div class="card">
            <h2><i class='bx bx-data'></i> Database Connection Needed in Railway</h2>
            <p>Your IHROL website is live on Railway, but the app service needs the connection variable from your MySQL service.</p>
            <p style="color: #ef4444;"><strong>Connection Error:</strong> <?php echo htmlspecialchars($err); ?></p>
            <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;">
            <h3>Quick 30-Second Fix in Railway:</h3>
            <ol>
                <li>In Railway, click on your <strong>ihrolanka</strong> service (on the left).</li>
                <li>Go to the <strong>Variables</strong> tab at the top.</li>
                <li>Click <strong>New Variable</strong> &rarr; <strong>Add Reference</strong>.</li>
                <li>Select <strong>MYSQL_URL</strong> from your MySQL service!</li>
            </ol>
            <p>Railway will automatically restart your app in 10 seconds and connect to the database!</p>
            <a href="javascript:location.reload()" class="btn">Refresh Page Once Connected</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Set charset to utf8mb4 for Sinhala and Tamil unicode text
$conn->set_charset("utf8mb4");
?>
