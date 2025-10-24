<?php
session_start();

// DB Connection
$conn = new mysqli('localhost', 'root', '', 'mobile_shop');
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// Get and normalize category name
$category_name = isset($_GET['name']) ? trim($_GET['name']) : '';
$category_name = preg_replace('/\s+/', ' ', $category_name);

$selected_company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;

if (!$category_name) {
    echo "<h2>Category not specified.</h2>";
    exit;
}

// Find category ID
$category_id = null;
$stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$stmt->bind_result($category_id);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($category_name) ?> Products</title>
    <link rel="stylesheet" href="category_view.css">
</head>
<body>

    <h2>Products in <?= htmlspecialchars($category_name) ?></h2>

    <?php if (is_null($category_id)): ?>
        <p style="text-align:center;">Category not found.</p>
    <?php else: ?>

        <!-- Company Filter Buttons -->
        <div class="company-buttons">
            <a href="category_view.php?name=<?= urlencode($category_name) ?>" class="<?= $selected_company_id == 0 ? 'active' : '' ?>">All</a>
            <?php
            $companyStmt = $conn->prepare("
                SELECT DISTINCT c.id, c.name 
                FROM companies c
                INNER JOIN category_products cp ON cp.company_id = c.id
                WHERE cp.category_id = ?
                ORDER BY c.name ASC
            ");
            $companyStmt->bind_param("i", $category_id);
            $companyStmt->execute();
            $result = $companyStmt->get_result();
            while ($company = $result->fetch_assoc()):
            ?>
                <a href="category_view.php?name=<?= urlencode($category_name) ?>&company_id=<?= $company['id'] ?>" class="<?= $selected_company_id == $company['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($company['name']) ?>
                </a>
            <?php endwhile; $companyStmt->close(); ?>
        </div>

        <!-- Products Grid -->
        <div class="product-grid">
        <?php
            if ($selected_company_id) {
                $prodStmt = $conn->prepare("SELECT id, name, price, image FROM category_products WHERE category_id = ? AND company_id = ?");
                $prodStmt->bind_param("ii", $category_id, $selected_company_id);
            } else {
                $prodStmt = $conn->prepare("SELECT id, name, price, image FROM category_products WHERE category_id = ?");
                $prodStmt->bind_param("i", $category_id);
            }

            $prodStmt->execute();
            $products = $prodStmt->get_result();
            $prodStmt->close();
        ?>

        <?php if ($products->num_rows > 0): ?>
            <?php while ($p = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    <p><strong><?= htmlspecialchars($p['name']) ?></strong></p>
                    <p>Price: ₹<?= number_format($p['price'], 2) ?></p>
                    <?php if(isset($_SESSION['user'])): ?>
    <!-- Already logged in: normal Add to Cart -->
    <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded">
            Add to Cart
        </button>
    </form>
<?php else: ?>
    <!-- Not logged in: redirect to Register -->
   <form method="POST" onsubmit="event.preventDefault(); addToCartFromCategory(<?= $row['id'] ?>, '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>', <?= $row['price'] ?>)">
    <button type="submit">Add to Cart</button>
</form>

<?php endif; ?>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No products found<?= $selected_company_id ? ' for this company' : '' ?>.</p>
        <?php endif; ?>
        </div>
    <?php endif; ?>

<?php $conn->close(); ?>


</body>
<script src="category_view.js"></script>
</html>
