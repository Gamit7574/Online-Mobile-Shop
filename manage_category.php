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
    die("Database connection failed: " . $conn->connect_error);
}

$msg = "";

// Handle Add, Delete, and Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Add category
    if (isset($_POST['add_category'])) {
        $category_name = trim($_POST['category_name']);
        $category_name = preg_replace('/\s+/', ' ', $category_name);

        if (!empty($category_name)) {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $category_name);
            if ($stmt->execute()) {
                $msg = "Category added successfully!";
            } else {
                $msg = "Error: " . $conn->error;
            }
            $stmt->close();
        } else {
            $msg = "Category name cannot be empty.";
        }
    }

    // Delete category
    if (isset($_POST['delete_category']) && isset($_POST['category_id'])) {
        $category_id = intval($_POST['category_id']);
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $category_id);
        if ($stmt->execute()) {
            $msg = "Category deleted successfully.";
        } else {
            $msg = "Delete failed: " . $conn->error;
        }
        $stmt->close();
    }

    // Update category
    if (isset($_POST['update_category']) && isset($_POST['category_id']) && isset($_POST['new_name'])) {
        $new_name = trim($_POST['new_name']);
        $new_name = preg_replace('/\s+/', ' ', $new_name);
        $category_id = intval($_POST['category_id']);

        if (!empty($new_name)) {
            $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
            $stmt->bind_param("si", $new_name, $category_id);
            if ($stmt->execute()) {
                $msg = "Category updated successfully.";
            } else {
                $msg = "Update failed: " . $conn->error;
            }
            $stmt->close();
        } else {
            $msg = "New category name cannot be empty.";
        }
    }
}

// Fetch categories
$categories_result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
   <link rel="stylesheet" href="manage_category.css">
</head>
<body>
    <div class="container">
        <h2>Manage Categories</h2>

        <!-- Add Category Form -->
        <form method="POST">
            <input type="text" name="category_name" placeholder="Enter new category" required />
            <button type="submit" name="add_category">Add</button>
        </form>

        <!-- Message -->
        <?php if ($msg): ?>
            <div class="msg"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <!-- Categories List -->
        <ul>
            <?php while($row = $categories_result->fetch_assoc()): ?>
                <li>
                    <a href="category_view.php?name=<?= urlencode($row['name']) ?>"><?= htmlspecialchars($row['name']) ?></a>

                    <!-- Delete Button -->
                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                        <input type="hidden" name="category_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="delete_category">Remove</button>
                    </form>

                    <!-- Update Form -->
                    <form method="POST" class="inline">
                        <input type="text" name="new_name" placeholder="New name" required>
                        <input type="hidden" name="category_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="update_category">Modify</button>
                    </form>
                </li>
            <?php endwhile; ?>
        </ul>

        <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
    </div>
</body>
</html>

<?php $conn->close(); ?>
