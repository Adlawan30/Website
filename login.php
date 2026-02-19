<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial,sans-serif; background:#111; }
        .login-box { width:350px; margin:100px auto; background:#fff; padding:20px; border-radius:8px; text-align:center; }
        input { width:90%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:4px; }
        button { background:#e63946; color:#fff; border:none; padding:10px; width:95%; margin-top:10px; cursor:pointer; border-radius:4px; font-size:16px; }
        button:hover { background:#c1121f; }
        .register-btn { background:#111; display:inline-block; text-decoration:none; color:#fff; padding:10px; width:95%; margin-top:8px; border-radius:4px; font-size:16px; }
        .register-btn:hover { background:#333; }
        .error { color:red; margin-bottom:10px; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>🏍️ Login</h2>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a href="register.php" class="register-btn">Register</a>
</div>
</body>
</html>
