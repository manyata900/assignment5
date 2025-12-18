<?php
if (isset($_COOKIE['user_color'])) {
    $color = $_COOKIE['user_color'];
    echo "<h2>Your selected color is: $color</h2>";
} else {
    echo "<h2>No color selected yet. Please go back and choose one.</h2>";
}
?>
