<?php
// Implemented by: Hachi Nesrine
session_start();
include 'config.php';

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: login.php?error=1");
    exit();
}

$username = trim($_POST['username']);
$password = $_POST['password'];
$safeUser = mysqli_real_escape_string($conn, $username);

$result = mysqli_query($conn, "SELECT user_id, username, password, role FROM user_account WHERE username='$safeUser'");
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {
        if ($user['role'] == "student") {
            $target = "student.php";
        } elseif ($user['role'] == "prof") {
            $target = "professor.php";
        } elseif ($user['role'] == "admin") {
            $target = "admin.php";
        } else {
            header("Location: login.php?error=2");
            exit();
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: " . $target);
        exit();
    }
}

header("Location: login.php?error=1");
exit();