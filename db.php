<?php
// Secure session configuration
if (session_status() === PHP_SESSION_NONE) {
    // Check if HTTPS is used, including via proxy (common for InfinityFree)
    $is_secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_start([
        'cookie_httponly' => true,
        'cookie_secure' => $is_secure,
        'cookie_samesite' => 'Lax',
    ]);
}

// ======================================
// 1. LOCALHOST CONNECTION
// ======================================
$conn = new mysqli("localhost", "root", "", "moderator_app");

if ($conn->connect_error) {
    die("Local connection failed: " . $conn->connect_error);
}

// ======================================
// 2. DEPLOYMENT CONNECTION (InfinityFree)
// ======================================
/*
// Uncomment this part when you are ready to post it online
require_once("includes/pdoconfig.php");

try {
    // A. Create PDO connection (for future proofing)
    $ConnectingDB = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set MySQL server timezone to match Africa/Lagos (UTC+1)
    $ConnectingDB->exec("SET time_zone = '+01:00'");
    
    // Set error handling
    $ConnectingDB->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode
    $ConnectingDB->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $pe) {
    die("Could not connect to the database via PDO :" . $pe->getMessage());
}

// B. Overwrite MySQLi connection for InfinityFree
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Deployment MySQLi connection failed: " . $conn->connect_error);
}
*/

include 'includes/functions.php';
?>