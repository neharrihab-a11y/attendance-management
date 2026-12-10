<?php
// Implemented by: Hachi Nesrine
include 'config.php';

$message = "";
$usernameError = "";
$username = "";
$email = "";
$role = "student";

if (isset($_POST['submit'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $email    = isset($_POST['email']) ? trim($_POST['email']) : "";
    $password = isset($_POST['password']) ? $_POST['password'] : "";
    $confirm  = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : "";
    $role     = isset($_POST['role']) ? $_POST['role'] : "";

    if ($username == "" || $email == "" || $password == "" || $confirm == "" || $role == "") {
        $message = "All fields are required.";
    } elseif ($password != $confirm) {
        $message = "Passwords do not match.";
    } elseif (!in_array($role, array("student", "prof", "admin"))) {
        $message = "Invalid role.";
    } else {
        $safeUser  = mysqli_real_escape_string($conn, $username);
        $safeEmail = mysqli_real_escape_string($conn, $email);

        $res = mysqli_query($conn, "SELECT user_id FROM user_account WHERE username='$safeUser'");
        if (!$res) {
            $message = "Query error: " . mysqli_error($conn);
        } elseif (mysqli_num_rows($res) > 0) {
            $usernameError = "This username is already taken.";
        } else {
            $res = mysqli_query($conn, "SELECT user_id FROM user_account WHERE email='$safeEmail'");
            if (!$res) {
                $message = "Query error: " . mysqli_error($conn);
            } elseif (mysqli_num_rows($res) > 0) {
                $message = "This email is already used.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $safeHash = mysqli_real_escape_string($conn, $hash);
                $sql = "INSERT INTO user_account (username, password, email, role)
                        VALUES ('$safeUser', '$safeHash', '$safeEmail', '$role')";
                if (mysqli_query($conn, $sql)) {
                    $message = "Account created successfully. <a href='login.php'>Go to login</a>";
                    $username = "";
                    $email = "";
                } else {
                    $message = "Error creating account: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#username").on("input", function () {
                $("#username-msg").text("");
            });
        });
    </script>
</head>
<body>
    <h2>Sign Up</h2>
    <form id="signup-form" method="post" action="signup.php">
        <p>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username"
                   value="<?php echo htmlspecialchars($username); ?>">
            <span id="username-msg" style="color:red;"><?php echo $usernameError; ?></span>
        </p>
        <p>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>">
        </p>
        <p>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        </p>
        <p>
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password">
        </p>
        <p>
            <label for="role">Role:</label>
            <select id="role" name="role">
                <option value="student" <?php if ($role == "student") echo "selected"; ?>>Student</option>
                <option value="prof" <?php if ($role == "prof") echo "selected"; ?>>Professor</option>
                <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>Administrator</option>
            </select>
        </p>
        <p>
            <input type="submit" name="submit" value="Sign Up">
        </p>
    </form>
    <p><?php echo $message; ?></p>
</body>
</html>