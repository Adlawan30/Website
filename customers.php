<?php
session_start();
require "db.php";

// Only allow logged-in users
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Handle adding a new customer
$add_error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_customer"])) {
    $name = trim($_POST["cust_name"]);
    $email = trim($_POST["cust_email"]);
    $phone = trim($_POST["cust_phone"]);
    $address = trim($_POST["cust_address"]);

    if (!$name || !$email || !$phone) {
        $add_error = "Name, Email, and Phone are required!";
    } else {
        // Ensure your 'customers' table has these columns: name, email, phone, address
        $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address]);
        header("Location: customers.php"); 
        exit;
    }
}

// Fetch all customers
$stmt = $pdo->query("SELECT * FROM customers ORDER BY id DESC");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MotoShop | Customers</title>
    <style>
        /* Shared Styles from Dashboard */
        body { font-family: 'Segoe UI', Arial, sans-serif; background:#111; color:#fff; margin:0; }
        .navbar { background:#000; padding:0 30px; display:flex; justify-content:space-between; align-items:center; height: 70px; border-bottom: 1px solid #333; }
        .logo { font-size:22px; font-weight:bold; color: #e63946; }
        .nav-container { display: flex; align-items: center; gap: 40px; }
        .nav-menu { list-style: none; display: flex; margin: 0; padding: 0; gap: 20px; }
        .nav-menu a { color: #aaa; text-decoration: none; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .nav-menu a:hover { color: #fff; }
        .nav-menu a.active { color: #e63946; border-bottom: 2px solid #e63946; padding-bottom: 5px; }
        .user-meta { display: flex; align-items: center; gap: 20px; border-left: 1px solid #333; padding-left: 20px; }
        .logout { background:#e63946; border:none; color:#fff; padding:8px 15px; border-radius:4px; cursor:pointer; font-weight: bold; }
        .container { padding:30px; }
        h2 { margin-bottom:20px; border-left: 4px solid #e63946; padding-left: 15px; }

        /* Form Customization */
        .add-form { background:#222; padding:20px; border-radius:8px; margin-bottom:40px; width:450px; border: 1px solid #333; }
        .add-form input, .add-form textarea { 
            width:95%; padding:10px; margin:8px 0; border-radius:4px; 
            border:1px solid #444; background: #333; color: #fff; font-family: inherit;
        }
        .add-form button { background:#e63946; color:#fff; border:none; padding:12px; width:100%; border-radius:4px; cursor:pointer; font-size: 16px; font-weight: bold; }
        
        /* Customer Card Styling */
        .cards { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:25px; }
        .card { background:#fff; color:#000; border-radius:12px; padding:20px; text-align:left; position: relative; border-bottom: 5px solid #e63946; }
        .card h3 { margin: 0 0 10px 0; color: #111; font-size: 1.4rem; }
        .card p { margin: 5px 0; color: #555; font-size: 0.95rem; }
        .card .label { font-weight: bold; color: #111; }
        .cust-icon { position: absolute; top: 20px; right: 20px; font-size: 2rem; opacity: 0.1; }
        .error { color:#e63946; margin-bottom:10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🏍️ MotoShop</div>
    <div class="nav-container">
        <ul class="nav-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="transactions.php">Transactions</a></li>
            <li><a href="inventory.php">Inventory</a></li>
            <li><a href="customers.php" class="active">Customers</a></li>
        </ul>
        <div class="user-meta">
            <span>Admin: <strong><?= htmlspecialchars($_SESSION["username"]); ?></strong></span>
            <form method="post" action="logout.php" style="margin:0;">
                <button class="logout">Logout</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <section id="add-customer-section">
        <h2>Register New Customer</h2>
        <div class="add-form">
            <?php if ($add_error) echo "<p class='error'>$add_error</p>"; ?>
            <form method="post">
                <input type="text" name="cust_name" placeholder="Full Name" required>
                <input type="email" name="cust_email" placeholder="Email Address" required>
                <input type="text" name="cust_phone" placeholder="Phone Number" required>
                <textarea name="cust_address" placeholder="Residential Address" rows="3"></textarea>
                <button type="submit" name="add_customer">Add Customer</button>
            </form>
        </div>
    </section>

    <section id="display-section">
        <h2>Customer Directory</h2>
        <div class="cards">
            <?php if (count($customers) === 0): ?>
                <p>No customers registered yet.</p>
            <?php else: ?>
                <?php foreach ($customers as $cust): ?>
                    <div class="card">
                        <div class="cust-icon">👤</div>
                        <h3><?= htmlspecialchars($cust['name']); ?></h3>
                        <p><span class="label">Email:</span> <?= htmlspecialchars($cust['email']); ?></p>
                        <p><span class="label">Phone:</span> <?= htmlspecialchars($cust['phone']); ?></p>
                        <p><span class="label">Address:</span> <?= htmlspecialchars($cust['address']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

</body>
</html>