<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']);
?>
<a href="logout.php">Logout</a>