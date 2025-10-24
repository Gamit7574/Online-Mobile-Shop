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

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_name = trim($_POST['brand_name']);

    if (!empty($brand_name)) {
        // Check if brand already exists
        $check = $conn->prepare("SELECT id FROM mobile_brands WHERE name = ?");
        $check->bind_param("s", $brand_name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Brand already exists.";
        } else {
            // Insert new brand
            $stmt = $conn->prepare("INSERT INTO mobile_brands (name) VALUES (?)");
            $stmt->bind_param("s", $brand_name);

            if ($stmt->execute()) {
                $success = "Brand added successfully!";
            } else {
                $error = "Failed to add brand.";
            }

            $stmt->close();
        }

        $check->close();
    } else {
        $error = "Brand name is required.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Mobile Brand</title>
  <link rel="stylesheet" href="add_mobile_brand.css">
</head>
<body>
  <div class="form-container">
    <h2>Add Mobile Brand</h2>
    <form method="POST" action="">
      <input type="text" name="brand_name" placeholder="Enter brand name" required />
      <input type="submit" value="Add Brand" />
    </form>

    <?php if ($error): ?>
      <p class="message error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
      <p class="message success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
