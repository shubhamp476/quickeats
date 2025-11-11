<?php
session_start();
session_unset();   // सभी सेशन वेरिएबल्स को अनसेट करें
session_destroy(); // सेशन को नष्ट करें
header('Location: admin_login.php'); // लॉगिन पेज पर रीडायरेक्ट करें
exit;
?>