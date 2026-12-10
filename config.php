<?php
// Implemented by: Hachi Nesrine
$conn = mysqli_connect("localhost", "root", "", "attendance");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");