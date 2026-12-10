<?php
// Implemented by: [FULL NAME]

header('Content-Type: application/json');

require_once "config.php";

$username = isset($_GET['username']) ? trim($_GET['username']) : '';

if ($username === '') {
    echo json_encode(array(
        "available" => false,
        "message"   => "Please enter a username."
    ));
    exit;
}

$sql  = "SELECT user_id FROM user_account WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(array(
        "available" => false,
        "message"   => "Server error. Please try again."
    ));
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$count = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($count > 0) {
    echo json_encode(array(
        "available" => false,
        "message"   => "Username is already used."
    ));
} else {
    echo json_encode(array(
        "available" => true,
        "message"   => "Username is available."
    ));
}
?>
