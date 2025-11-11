<?php
session_start();

// ✅ Correct MySQL Connection
$mysqli = new mysqli(
    "sql309.infinityfree.com",      // Host
    "if0_39453259",                 // Username
    "ZTmL68SGy1iQSS",               // Password
    "if0_39453259_oyes"             // Database
);

// ❌ Show error if connection fails
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// ✅ SMTP Settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'shubhampan47610@gmail.com');
define('SMTP_PASSWORD', 'diow qeqp bovp uuih'); // Use your valid App Password
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_PORT', 587);

// ✅ Change this to your InfinityFree site URL
define('BASE_URL', 'https://oyes.free.nf/distributor/index.php');
?>
