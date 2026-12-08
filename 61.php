<?php
session_start();

$timeout = 60;

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_SESSION['last_activity'])) {
    $inactive = time() - $_SESSION['last_activity'];

    if ($inactive > $timeout) {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

$_SESSION['last_activity'] = time();

echo "Welcome to Dashboard, " . htmlspecialchars($_SESSION['username']) . "<br>Session is active.";
?>