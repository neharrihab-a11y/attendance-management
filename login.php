<?php
// Implemented by: Hachi Nesrine
$error = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == "1") {
        $error = "Invalid username or password.";
    } elseif ($_GET['error'] == "2") {
        $error = "Your account role is not recognized.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if ($error != "") { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="post" action="check_login.php">
        <p>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </p>
        <p>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </p>
        <p>
            <input type="submit" value="Login">
        </p>
    </form>
    <p><a href="signup.php">Create an account</a></p>
</body>
</html>