<?php
session_start();

// Remove only admin session
if (isset($_SESSION['admin'])) {
    unset($_SESSION['admin']);
}

// Destroy session fully
session_destroy();

// Redirect to admin login page
header("Location: admin_login.php");
exit;
?>