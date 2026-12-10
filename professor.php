<?php
// Implemented by: Hachi Nesrine
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "prof") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Professor</title></head>
<body>
    <h2>Welcome <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
    <p>Professor page (stub).</p>
    <a href="logout.php">Logout</a>
</body>
</html>