<?php
// Implemented by: Hachi Nesrine
session_start();
$_SESSION = array();
session_destroy();
header("Location: login.php");
exit();