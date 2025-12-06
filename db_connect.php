<?php
// db_connect.php

$host = "localhost";
$user = "root";        // change if needed
$pass = "Disha1122";            // change if you have a password
$dbname = "event_booking";  // create this DB in phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8");
?>
