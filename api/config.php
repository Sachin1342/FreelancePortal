<?php
// api/config.php - XAMPP default config (drop into C:\xampp\htdocs\FreelancePortal\api\config.php)
// NOTE: Change secrets in production.
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "freelance_portal";

$jwt_secret = "replace_this_with_a_long_random_secret_!2025";
$razorpay_key_id = "rzp_test_1DP5mmOlF5G5ag";
$razorpay_key_secret = "1234567890abcdefghijk";

// Create DB connection (mysqli)
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>