<?php
// Implemented by: [Guidoum Serine]

// 1) Start the session (before any HTML output)
session_start();

// 2) Check authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    // Not authenticated -> login page
    header("Location: login.php");
    exit;
}

// 3) Authenticated but not a professor -> deny access and redirect by role
if ($_SESSION['role'] != 'prof') {
    if ($_SESSION['role'] == 'student') {
        header("Location: student.php");
    } else if ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        // Unknown role: send back to login
        header("Location: login.php");
    }
    exit;
}

// 4) Role is 'prof' -> the page is displayed
$username = $_SESSION['username'];

// Sample students (last name, first name)
$arrStudents = array(
    array("Benali", "Karim"),
    array("Haddad", "Amina"),
    array("Mansouri", "Yacine"),
    array("Talbi", "Lina")
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Session</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { color: #333; }
        table { border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #999; padding: 8px 14px; text-align: center; }
        th { background-color: #eee; }
        a { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Attendance Session</h1>
    <p>Welcome <?php echo htmlspecialchars($username); ?></p>

    <table>
        <tr>
            <th>Last Name</th>
            <th>First Name</th>
            <th>Present</th>
            <th>Participated</th>
        </tr>
        <?php
        for ($i = 0; $i < count($arrStudents); $i++) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($arrStudents[$i][0]) . "</td>";
            echo "<td>" . htmlspecialchars($arrStudents[$i][1]) . "</td>";
            echo "<td><input type=\"checkbox\" name=\"present_" . $i . "\"></td>";
            echo "<td><input type=\"checkbox\" name=\"participated_" . $i . "\"></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <a href="logout.php">Logout</a>
</body>
</html>