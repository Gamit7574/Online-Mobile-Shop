<?php
session_start();

// If admin is logged in
if (isset($_SESSION['admin'])) {
    unset($_SESSION['admin']);
    session_destroy();
    header("Location: admin_login.php");
    exit;
}

// If customer is logged in
if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
    session_destroy();
    header("Location: clogin.php");
    exit;
}

// Default fallback
session_destroy();
header("Location: index.php");
exit;
?>
