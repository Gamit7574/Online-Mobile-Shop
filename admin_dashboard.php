<?php
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit;
}

// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'mobile_shop';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$categories_result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <script src="admin_dashboard.js"></script>
</head>
<body>

    <div class="dashboard-container">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['admin_email']) ?></h2>

        <ul class="nav-links">
            <li><a href="change_credentials.php">Change Email or Password</a></li>
            <li><a href="manage_category.php">Manage Categories</a></li>
            <li><a href="admin_logout.php" class="logout-button" onclick="return confirmLogout();">Logout</a></li>
        </ul>

        <div class="category-buttons">
            <h3>Manage Category Pages</h3>
            <?php while ($cat = $categories_result->fetch_assoc()): 
                $category_name = htmlspecialchars($cat['name']);
                $category_url = (strtolower($cat['name']) === 'phone') 
                    ? 'add_mobile.php' 
                    : 'category_products.php?name=' . urlencode($cat['name']);
            ?>
                <a href="<?= $category_url ?>"><?= $category_name ?></a>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>

<?php $conn->close(); ?>
