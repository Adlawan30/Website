<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

// --- HANDLE ADDING A NEW TRANSACTION ---
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_transaction"])) {
    $customer_id = $_POST["customer_id"];
    $motor_id = $_POST["motor_id"];

    if (!$customer_id || !$motor_id) {
        $msg = "Please select both a customer and a motorcycle.";
    } else {
        // 1. Get motorcycle details from motorcycles table
        $stmtPrice = $pdo->prepare("SELECT price, name FROM motorcycles WHERE id = ?");
        $stmtPrice->execute([$motor_id]);
        $bike = $stmtPrice->fetch();

        if ($bike) {
            // 2. Insert into transactions table using your SQL column names:
            // motor_name, price_paid (transaction_date is automatic)
            $stmt = $pdo->prepare("INSERT INTO transactions (customer_id, motor_id, motor_name, price_paid) VALUES (?, ?, ?, ?)");
            
            if($stmt->execute([$customer_id, $motor_id, $bike['name'], $bike['price']])) {
                $msg = "Transaction successfully recorded!";
            } else {
                $msg = "Error recording transaction.";
            }
        } else {
            $msg = "Motorcycle not found.";
        }
    }
}

// Fetch Customers for dropdown
$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch Available Motorcycles for dropdown
$motorcycles = $pdo->query("SELECT id, name, price FROM motorcycles ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch Transaction History
$stmtHistory = $pdo->query("
    SELECT t.*, c.name as customer_name 
    FROM transactions t 
    LEFT JOIN customers c ON t.customer_id = c.id 
    ORDER BY t.id DESC
");
$history = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MotoShop | Transactions</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background:#111; color:#fff; margin:0; }
        .navbar { background:#000; padding:0 30px; display:flex; justify-content:space-between; align-items:center; height: 70px; border-bottom: 1px solid #333; }
        .logo { font-size:22px; font-weight:bold; color: #e63946; }
        .nav-container { display: flex; align-items: center; gap: 40px; }
        .nav-menu { list-style: none; display: flex; margin: 0; padding: 0; gap: 20px; }
        .nav-menu a { color: #aaa; text-decoration: none; font-size: 15px; transition: 0.3s; padding: 5px 0; }
        .nav-menu a:hover { color: #fff; }
        .nav-menu a.active { color: #e63946; border-bottom: 2px solid #e63946; }
        .user-meta { display: flex; align-items: center; gap: 20px; border-left: 1px solid #333; padding-left: 20px; }
        .logout { background:#e63946; border:none; color:#fff; padding:8px 15px; border-radius:4px; cursor:pointer; }
        .container { padding:30px; }
        .add-form { background:#222; padding:25px; border-radius:8px; margin-bottom:40px; width:450px; border: 1px solid #333; }
        .add-form select { width:100%; padding:12px; margin:10px 0; border-radius:4px; border:1px solid #444; background: #333; color: #fff; }
        .success-msg { background: #2a9d8f; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1a; border-radius: 8px; overflow: hidden; }
        th { background: #333; color: #e63946; text-align: left; padding: 15px; text-transform: uppercase; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #222; color: #ccc; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🏍️ MotoShop</div>
    <div class="nav-container">
        <ul class="nav-menu">
            <li><a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a></li>
            <li><a href="transactions.php" class="<?= ($current_page == 'transactions.php') ? 'active' : ''; ?>">Transactions</a></li>
            <li><a href="inventory.php" class="<?= ($current_page == 'inventory.php') ? 'active' : ''; ?>">Inventory</a></li>
            <li><a href="customers.php" class="<?= ($current_page == 'customers.php') ? 'active' : ''; ?>">Customers</a></li>
        </ul>
        <div class="user-meta">
            <span>Admin: <strong><?= htmlspecialchars($_SESSION["username"] ?? 'Admin'); ?></strong></span>
            <form method="post" action="logout.php" style="margin:0;"><button class="logout">Logout</button></form>
        </div>
    </div>
</div>

<div class="container">
    <?php if ($msg) echo "<div class='success-msg'>$msg</div>"; ?>

    <h2>Add New Transaction</h2>
    <div class="add-form">
        <form method="post">
            <label style="font-size: 12px; color: #888;">SELECT CUSTOMER</label>
            <select name="customer_id" required>
                <option value="">-- Choose Customer --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['name']); ?></option>
                <?php endforeach; ?>
            </select>

            <label style="font-size: 12px; color: #888;">SELECT MOTORCYCLE</label>
            <select name="motor_id" required>
                <option value="">-- Choose Motorcycle --</option>
                <?php foreach ($motorcycles as $m): ?>
                    <option value="<?= $m['id']; ?>"><?= htmlspecialchars($m['name']); ?> - $<?= number_format($m['price'], 2); ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="add_transaction" style="background:#e63946; color:#fff; border:none; padding:12px; width:100%; border-radius:4px; cursor:pointer; font-weight:bold;">Record Transaction</button>
        </form>
    </div>

    <h2>Transaction History</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Motorcycle</th>
                <th>Price Paid</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($history as $row): ?>
                <tr>
                    <td>#<?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['customer_name'] ?? 'Deleted Customer'); ?></td>
                    <td><?= htmlspecialchars($row['motor_name']); ?></td>
                    <td style="color: #2ecc71;">$<?= number_format($row['price_paid'], 2); ?></td>
                    <td><?= date("M d, Y", strtotime($row['transaction_date'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>