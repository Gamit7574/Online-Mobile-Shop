<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit;
}

$message = '';
$conn = new mysqli("localhost", "root", "", "mobile_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$currentEmail = $_SESSION['admin_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newEmail = $_POST['new_email'];
    $newPassword = $_POST['new_password'];

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE admins SET email = ?, password = ? WHERE email = ?");
    $stmt->bind_param("sss", $newEmail, $newPassword, $currentEmail);

    if ($stmt->execute()) {
        $_SESSION['admin_email'] = $newEmail;
        $message = "✅ Credentials updated successfully.";
    } else {
        $message = "❌ Error updating credentials.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Credentials - MangoTrove</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="change_credentials.css">

    <script src="change_credentials.js"></script>
</head>
<body>
    <div class="form-container">
        <h2>Change Email or Password</h2>
        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form name="changeForm" method="post" onsubmit="return validateForm();">
            <input type="email" name="new_email" placeholder="New Email" required>
            <input type="text" name="new_password" placeholder="New Password" required>
            <input type="submit" value="Update">
        </form>
        <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
    </div>
</body>
</html>
