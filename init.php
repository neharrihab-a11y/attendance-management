<?php
// Implemented by: Hachi Nesrine
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("<p>Connection to MySQL failed: " . mysqli_connect_error() . "</p>");
}

$sql = "CREATE DATABASE IF NOT EXISTS attendance";
if (mysqli_query($conn, $sql)) {
    echo "<p>Success: database 'attendance' is ready.</p>";
} else {
    die("<p>Error creating database: " . mysqli_error($conn) . "</p>");
}

if (!mysqli_select_db($conn, "attendance")) {
    die("<p>Error selecting database: " . mysqli_error($conn) . "</p>");
}

$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($conn, $sql)) {
    echo "<p>Success: table 'user_account' is ready.</p>";
} else {
    echo "<p>Error creating table: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);