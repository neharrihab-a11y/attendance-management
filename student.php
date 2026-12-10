<?php
// Implemented by: Hachi Nesrine
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "student") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Student</title></head>
<body>
    <h2>Welcome <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
    <p>Student page (stub).</p>
    <a href="logout.php">Logout</a>
</body>
</html>