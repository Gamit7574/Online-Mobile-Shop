<?php
session_start();

if (!isset($_SESSION['user'])) {
    // Redirect to login page and return back to index.php
    $redirect = 'clogin.php?redirect=' . urlencode('index.php');
    header("Location: $redirect");
    exit;
}

$product_id = intval($_POST['product_id'] ?? 0);
if ($product_id <= 0) {
    header('Location: index.php');
    exit;
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
$_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;

// Redirect back to index.php (or referrer)
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $back");
exit;
