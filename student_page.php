<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] !== "student" && $_SESSION["role"] !== "admin") {
    echo "<h2>Access Denied!</h2>";
    exit;
}
?>

<h2>Student Page</h2>
<p>This page is visible to students and admins.</p>
