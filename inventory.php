<?php
session_start();
require "db.php";

// Only allow logged-in users
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Handle adding new motorcycle stock
$inventory_error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_inventory"])) {
    $brand = trim($_POST["brand"]);
    $model = trim($_POST["model"]);
    $year  = (int)$_POST["year"];
    $cc    = (int)$_POST["engine_cc"];
    $qty   = (int)$_POST["quantity"];

    if (!$brand || !$model || $year < 1900 || $qty < 0) {
        $inventory_error = "Please fill in all details correctly!";
    } else {
        // Query targets the motorcycle inventory table
        $stmt = $pdo->prepare("INSERT INTO motorcycle_inventory (brand, model, model_year, engine_cc, quantity) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$brand, $model, $year, $cc, $qty]);
        header("Location: inventory.php"); 
        exit;
    }
}

// Fetch motorcycle inventory
$stmt = $pdo->query("SELECT * FROM motorcycle_inventory ORDER BY brand ASC, model_year DESC");
$bikes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MotoShop | Bike Inventory</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background:#111; color:#fff; margin:0; }
        .navbar { background:#000; padding:0 30px; display:flex; justify-content:space-between; align-items:center; height: 70px; border-bottom: 1px solid #333; }
        .logo { font-size:22px; font-weight:bold; color: #e63946; }
        .nav-container { display: flex; align-items: center; gap: 40px; }
        .nav-menu { list-style: none; display: flex; margin: 0; padding: 0; gap: 20px; }
        .nav-menu a { color: #aaa; text-decoration: none; font-size: 15px; font-weight: 500; }
        .nav-menu a.active { color: #e63946; border-bottom: 2px solid #e63946; padding-bottom: 5px; }
        
        .container { padding:30px; }
        h2 { margin-bottom:20px; border-left: 4px solid #e63946; padding-left: 15px; }

        /* Stock Form */
        .add-form { background:#222; padding:20px; border-radius:8px; margin-bottom:40px; border: 1px solid #333; }
        .form-row { display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 12px; color: #888; text-transform: uppercase; }
        .add-form input, .add-form select { 
            padding:10px; border-radius:4px; border:1px solid #444; background: #333; color: #fff; width: 160px;
        }
        .btn-add { background:#e63946; color:#fff; border:none; padding:11px 25px; border-radius:4px; cursor:pointer; font-weight: bold; height: 40px; }

        /* Bike Inventory Cards */
        .inventory-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .bike-card { background: #1a1a1a; border: 1px solid #333; border-radius: 12px; overflow: hidden; transition: 0.3s; position: relative; }
        .bike-card:hover { border-color: #e63946; transform: translateY(-3px); }
        
        .card-header { padding: 20px; border-bottom: 1px solid #222; }
        .brand-name { color: #e63946; font-weight: bold; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .model-name { font-size: 20px; font-weight: bold; margin: 5px 0; }
        .specs { font-size: 13px; color: #aaa; }

        .card-body { padding: 20px; display: flex; justify-content: space-between; align-items: center; background: #222; }
        .qty-circle { text-align: center; }
        .qty-num { display: block; font-size: 28px; font-weight: bold; color: #fff; }
        .qty-label { font-size: 10px; color: #777; text-transform: uppercase; }

        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .in-stock { background: #2ecc71; color: #000; }
        .low-stock { background: #f1c40f; color: #000; }
        .no-stock { background: #e63946; color: #fff; }

        .error { color:#e63946; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">🏍️ MotoShop</div>
    <div class="nav-container">
        <ul class="nav-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="transactions.php">Transactions</a></li>
            <li><a href="inventory.php" class="active">Inventory</a></li>
            <li><a href="customers.php">Customers</a></li>
        </ul>
        <div class="user-meta">
            <a href="logout.php" style="color:#e63946; text-decoration:none; font-weight:bold; font-size:14px;">Logout</a>
        </div>
    </div>
</div>

<div class="container">
    <h2>Add Motorcycle to Stock</h2>
    <div class="add-form">
        <?php if ($inventory_error) echo "<p class='error'>$inventory_error</p>"; ?>
        <form method="post" class="form-row">
            <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand" placeholder="e.g. Honda" required>
            </div>
            <div class="form-group">
                <label>Model Name</label>
                <input type="text" name="model" placeholder="e.g. CBR500R" required>
            </div>
            <div class="form-group">
                <label>Year</label>
                <input type="number" name="year" value="2024" min="1900" max="2026" required>
            </div>
            <div class="form-group">
                <label>Engine (cc)</label>
                <input type="number" name="engine_cc" placeholder="e.g. 500" required>
            </div>
            <div class="form-group">
                <label>Qty in Showroom</label>
                <input type="number" name="quantity" value="1" min="0" required>
            </div>
            <button type="submit" name="add_inventory" class="btn-add">Add Unit</button>
        </form>
    </div>

    <h2>Showroom Inventory</h2>
    <div class="inventory-grid">
        <?php if (count($bikes) === 0): ?>
            <p style="color:#666;">No motorcycles registered in inventory.</p>
        <?php else: ?>
            <?php foreach ($bikes as $bike): ?>
                <?php 
                    $q = $bike['quantity'];
                    $status = ($q > 5) ? 'in-stock' : (($q > 0) ? 'low-stock' : 'no-stock');
                    $label = ($q > 5) ? 'AVAILABLE' : (($q > 0) ? 'LIMITED' : 'SOLD OUT');
                ?>
                <div class="bike-card">
                    <div class="card-header">
                        <span class="brand-name"><?= htmlspecialchars($bike['brand']); ?></span>
                        <div class="model-name"><?= htmlspecialchars($bike['model']); ?></div>
                        <div class="specs"><?= $bike['model_year']; ?> &bull; <?= $bike['engine_cc']; ?>cc</div>
                    </div>
                    <div class="card-body">
                        <div class="qty-circle">
                            <span class="qty-num"><?= $q; ?></span>
                            <span class="qty-label">Units Left</span>
                        </div>
                        <span class="status-badge <?= $status; ?>"><?= $label; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>