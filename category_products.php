<?php
session_start();
//if (!isset($_SESSION['admin_email'])) {
   // header("Location: admin_login.php");
   // exit;
//}

$conn = new mysqli('localhost', 'root', '', 'mobile_shop');
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// Get category
$category_name = isset($_GET['name']) ? trim($_GET['name']) : '';
if (!$category_name) die("Category not specified.");

$stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$stmt->bind_result($category_id);
$stmt->fetch();
$stmt->close();
if (is_null($category_id)) die("Invalid category.");

$error = "";
$success = "";

// Handle add company
if (isset($_POST['add_company'])) {
    $new_company = trim($_POST['new_company']);
    if (!$new_company) {
        $error = "❌ Company name is required.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM companies WHERE name = ?");
        $stmt->bind_param("s", $new_company);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "❌ Company already exists.";
        }
        $stmt->close();
        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO companies (name) VALUES (?)");
            $stmt->bind_param("s", $new_company);
            if ($stmt->execute()) {
                $success = "✅ Company added successfully.";
            } else {
                $error = "❌ Failed to add company.";
            }
            $stmt->close();
        }
    }
}

// Handle remove company
if (isset($_POST['remove_company'])) {
    $remove_company_id = intval($_POST['remove_company_id']);
    if ($remove_company_id) {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM category_products WHERE company_id = ?");
        $stmt->bind_param("i", $remove_company_id);
        $stmt->execute();
        $stmt->bind_result($product_count);
        $stmt->fetch();
        $stmt->close();

        if ($product_count > 0) {
            $error = "❌ Cannot delete company with associated products.";
        } else {
            $stmt = $conn->prepare("DELETE FROM companies WHERE id = ?");
            $stmt->bind_param("i", $remove_company_id);
            if ($stmt->execute()) {
                $success = "✅ Company removed successfully.";
            } else {
                $error = "❌ Failed to remove company.";
            }
            $stmt->close();
        }
    } else {
        $error = "❌ Please select a company to remove.";
    }
}

// Handle add product
if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $company_id = intval($_POST['company_id']);

    if (!$name || !$price || !$company_id || !isset($_FILES['image'])) {
        $error = "❌ All fields are required.";
    } else {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if ($_FILES['image']['error'] === 0 && in_array($_FILES['image']['type'], $allowed)) {
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $target_path = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $stmt = $conn->prepare(
                    "INSERT INTO category_products (category_id, name, price, company_id, image)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("isdss", $category_id, $name, $price, $company_id, $target_path);

                if ($stmt->execute()) {
                    $success = "✅ Product added successfully!";
                } else {
                    $error = "❌ Failed to insert product into database.";
                }
                $stmt->close();
            } else {
                $error = "❌ Failed to upload image.";
            }
        } else {
            $error = "❌ Invalid or missing image file.";
        }
    }
}

// Handle delete product
if (isset($_POST['delete_product'])) {
    $delete_id = intval($_POST['delete_product_id']);
    if ($delete_id) {
        // Optionally fetch image path to delete file
        $stmt = $conn->prepare("SELECT image FROM category_products WHERE id = ? AND category_id = ?");
        $stmt->bind_param("ii", $delete_id, $category_id);
        $stmt->execute();
        $stmt->bind_result($img_path);
        if ($stmt->fetch()) {
            $stmt->close();
            $stmt = $conn->prepare("DELETE FROM category_products WHERE id = ? AND category_id = ?");
            $stmt->bind_param("ii", $delete_id, $category_id);
            if ($stmt->execute()) {
                if ($img_path && file_exists($img_path)) {
                    @unlink($img_path);
                }
                $success = "✅ Product deleted successfully.";
            } else {
                $error = "❌ Failed to delete product.";
            }
            $stmt->close();
        } else {
            $stmt->close();
            $error = "❌ Product not found.";
        }
    } else {
        $error = "❌ Invalid product selection.";
    }
}

// Handle change price
if (isset($_POST['change_price'])) {
    $cp_id = intval($_POST['cp_id']);
    $new_price = trim($_POST['new_price']);
    if ($cp_id && $new_price !== '') {
        $stmt = $conn->prepare("UPDATE category_products SET price = ? WHERE id = ? AND category_id = ?");
        $stmt->bind_param("dii", $new_price, $cp_id, $category_id);
        if ($stmt->execute()) {
            $success = "✅ Price updated successfully.";
        } else {
            $error = "❌ Failed to update price.";
        }
        $stmt->close();
    } else {
        $error = "❌ Please provide a valid product and price.";
    }
}

// Fetch companies for dropdowns
$companies = [];
$rc = $conn->query("SELECT id, name FROM companies ORDER BY name ASC");
while ($row = $rc->fetch_assoc()) {
    $companies[] = $row;
}

// Fetch current products in this category
$products = [];
$stmt = $conn->prepare("
    SELECT cp.id, cp.name, cp.price, cp.image, c.name AS company_name
    FROM category_products cp
    JOIN companies c ON cp.company_id = c.id
    WHERE cp.category_id = ?
    ORDER BY cp.id DESC
");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    $products[] = $r;
}
$stmt->close();

$conn->close();
?>
<?php
// (Your PHP backend code remains unchanged)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($category_name) ?> Products Management</title>

    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet"/>

    <!-- JS Libraries -->
    <script src="category_products.js"></script>
    <script src="category_products.js"></script>
    <script src="category_products.js"></script>

   <link rel="stylesheet" href="category_products.css">

</head>
<body>

<div class="container">
    <h2>Manage Products in “<?= htmlspecialchars($category_name) ?>”</h2>

    <!-- Messages -->
    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <!-- Add Product Form -->
    <form method="POST" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="add_product" value="1" />

        <div class="form-row">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input id="product_name" type="text" name="name" placeholder="Enter product name" required />
            </div>

            <div class="form-group">
                <label for="company_id">Company</label>
                <select id="company_id" name="company_id" required>
                    <option value="" disabled selected>-- Select Company --</option>
                    <?php foreach ($companies as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Price</label>
                <input id="price" type="number" step="0.01" min="0" name="price" placeholder="Enter price" required />
            </div>

            <div class="form-group">
                <label for="image">Product Image</label>
                <input id="image" type="file" name="image" accept="image/*" required />
            </div>
        </div>

        <input type="submit" value="➕ Add Product" />
    </form>

    <!-- Add Company Form -->
    <form method="POST" class="inline-forms" novalidate>
        <input type="hidden" name="add_company" value="1" />
        <div class="form-group">
            <label for="new_company">Add New Company</label>
            <input id="new_company" type="text" name="new_company" placeholder="Company name" required />
        </div>
        <div>
            <input type="submit" value="🏢 Add Company" />
        </div>
    </form>

    <!-- Remove Company Form -->
    <form method="POST" class="remove-form" novalidate>
        <input type="hidden" name="remove_company" value="1" />
        <div class="form-group">
            <label for="remove_company_id">Select Company to Remove</label>
            <select id="remove_company_id" name="remove_company_id" required>
                <option value="" disabled selected>-- Select Company --</option>
                <?php foreach ($companies as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <input type="submit" value="🗑️ Remove Company" class="btn-danger" />
        </div>
    </form>

    <!-- Products Table -->
    <?php if (count($products) > 0): ?>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Company</th>
                <th>Price</th>
                <th>Change Price</th>
                <th>Delete</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $prod): ?>
                <tr>
                    <td><?= $prod['id'] ?></td>
                    <td><img src="<?= htmlspecialchars($prod['image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" class="product-img" /></td>
                    <td><?= htmlspecialchars($prod['name']) ?></td>
                    <td><?= htmlspecialchars($prod['company_name']) ?></td>
                    <td><?= number_format((float)$prod['price'], 2, '.', '') ?></td>
                    <td>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="change_price" value="1" />
                            <input type="hidden" name="cp_id" value="<?= $prod['id'] ?>" />
                            <input class="price-input" type="number" name="new_price" step="0.01" min="0" value="<?= number_format((float)$prod['price'], 2, '.', '') ?>" required />
                            <input type="submit" class="btn-secondary" value="💲 Change" />
                        </form>
                    </td>
                    <td>
                        <form method="POST" class="delete-form" style="margin: 0;">
                            <input type="hidden" name="delete_product" value="1" />
                            <input type="hidden" name="delete_product_id" value="<?= $prod['id'] ?>" />
                            <input type="submit" class="btn-danger" value="🗑️ Delete" />
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; margin-top: 40px; font-style: italic; color: #666;">
            No products found in this category yet.
        </p>
    <?php endif; ?>

    <a href="admin_dashboard.php" class="back">← Back to Dashboard</a>
</div>

<script src="js/category_products.js"></script>

</body>
</html>
