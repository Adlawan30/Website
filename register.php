<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $contact = trim($_POST["contact"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        $error = "Passwords do not match";
    } else {
        // Check if username or email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->rowCount() > 0) {
            $error = "Username or email already exists";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, email, contact, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $contact, $hashedPassword]);

            // Redirect to login after successful registration
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial,sans-serif; background:#111; }
        .register-box { width:360px; margin:100px auto; background:#fff; padding:20px; border-radius:8px; text-align:center; }
        input { width:90%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:4px; }
        button { background:#e63946; color:#fff; border:none; padding:10px; width:95%; margin-top:10px; cursor:pointer; border-radius:4px; font-size:16px; }
        button:hover { background:#c1121f; }
        .error { color:red; margin-bottom:10px; }
        a { display:block; margin-top:10px; text-decoration:none; color:#111; font-size:14px; }
        a:hover { color:#e63946; }
    </style>
</head>
<body>
<div class="register-box">
    <h2>🏍️ Register</h2>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="contact" placeholder="Contact Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
    <a href="login.php">Already have an account? Login</a>
</div>
</body>
</html>
