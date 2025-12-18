<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Welcome, <?php echo $_SESSION["username"]; ?>!</h2>
<p>Your role: <strong><?php echo $_SESSION["role"]; ?></strong></p>

<nav>
    <a href="admin_page.php">Admin Page</a> |
    <a href="student_page.php">Student Page</a> |
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>
