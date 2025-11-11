<?php
$host = 'sql309.infinityfree.com';
$user = 'if0_39453259';
$pass = 'ZTmL68SGy1iQSS';
$dbname = 'if0_39453259_oyes';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}
?>
