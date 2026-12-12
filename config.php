<?php
date_default_timezone_set("Asia/Dhaka");

$conn = new mysqli("localhost", "root", "", "blood_donor_finder");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+06:00'");
$GROUPS      = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];
$AREAS       = ["Mirpur", "Dhanmondi", "Uttara", "Mohammadpur", "Gulshan"];
$MAX_PER_DAY = 3;
$ADMIN_CODE  = "NNNT";
?>
