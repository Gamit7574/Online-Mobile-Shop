<?php
// DB connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'mobile_shop';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Shop by Category</title>
 <link rel="stylesheet" href="category.css">

</head>
<body>

  <section class="category-section">
    <h2 class="section-title">Shop by Category</h2>
    <div class="categories">
      <?php while($row = $categories->fetch_assoc()): ?>
        <div class="category-card" onclick="handleClick('<?= urlencode($row['name']) ?>')">
          <span><?= htmlspecialchars($row['name']) ?></span>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

 <!-- <script src="js/category.js"></script> -->
  <script src="category.js"></script>



</body>
</html>

<?php $conn->close(); ?>
