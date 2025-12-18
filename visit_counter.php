<?php
// Start the session
session_start();

// Reset counter if reset button is clicked
if (isset($_GET['reset'])) {
    unset($_SESSION['visit_count']); // remove the session variable
    header("Location: visit_counter.php"); // reload the page
    exit;
}

// Initialize or update visit_count
if (isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count']++;
} else {
    $_SESSION['visit_count'] = 1;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Page Visit Counter</h2>

<p>You have visited this page <strong><?php echo $_SESSION['visit_count']; ?></strong> times in this session.</p>

<!-- Reset button -->
<a href="visit_counter.php?reset=true">
    <button>Reset Counter</button>
</a>

</body>
</html>
