<?php
session_start();
require __DIR__ . '/db.php'; // Database connection

$errors = [];
$email = '';
$password_hash = '';
$redirect = isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password_hash = $_POST['password'] ?? '';

    if ($email === '' || $password_hash === '') {
        $errors[] = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password_hash, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['first_name'] . " " . $user['last_name'],
                'email' => $email
            ];
            header("Location: $redirect");
            exit;
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login - MangoTrove</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="clogin.css">
</head>
<body>
<div class="login-container">
    <h2>Customer Login</h2>
    <?php if ($errors): ?>
        <div class="error-message"><?= implode("<br>", $errors) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <div class="footer-text">
        Don’t have an account? <a href="cregister.php" style="color: var(--primary-dark);">Register</a>
    </div>
</div>
</body>
</html>
