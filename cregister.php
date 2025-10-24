<?php
session_start();
require __DIR__ . '/db.php';

$errors = [];
$old = ['first_name' => '', 'last_name' => '', 'mobile' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $mobile     = trim($_POST['mobile'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $pass       = $_POST['password'] ?? '';
    $repass     = $_POST['repassword'] ?? '';
    $old = compact('first_name', 'last_name', 'mobile', 'email');

    if ($first_name === '' || $last_name === '' || $mobile === '' || $email === '' || $pass === '' || $repass === '') {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif ($pass !== $repass) {
        $errors[] = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "Email is already registered.";
        }
    }

    if (!$errors) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, mobile, email, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $mobile, $email, $hashed);
        if ($stmt->execute()) {
            $_SESSION['user'] = [
                'id' => $stmt->insert_id,
                'name' => $first_name . " " . $last_name,
                'email' => $email
            ];
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Registration - MangoTrove</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cregister.css">
</head>
<body>
<div class="register-container">
    <h2>Customer Registration</h2>
    <?php if ($errors): ?>
        <div class="error-message"><?= implode("<br>", $errors) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="first_name" placeholder="First Name" value="<?= htmlspecialchars($old['first_name']) ?>" required>
        <input type="text" name="last_name" placeholder="Last Name" value="<?= htmlspecialchars($old['last_name']) ?>" required>
        <input type="text" name="mobile" placeholder="Mobile" value="<?= htmlspecialchars($old['mobile']) ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($old['email']) ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="repassword" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <div class="footer-text">
        Already have an account? <a href="clogin.php" style="color: var(--primary-dark);">Login</a>
    </div>
</div>
</body>
</html>
