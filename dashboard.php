<?php
session_start();
require "db.php";

// Only allow logged-in users
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Get the current page filename to set the active red link
$current_page = basename($_SERVER['PHP_SELF']);

// Handle adding a new motorcycle
$add_error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_motor"])) {
    $name = trim($_POST["motor_name"]);
    $price = trim($_POST["motor_price"]);
    $image = trim($_POST["motor_image"]);

    if (!$name || !$price || !$image) {
        $add_error = "All fields are required!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO motorcycles (name, price, image) VALUES (?, ?, ?)");
        $stmt->execute([$name, $price, $image]);
        header("Location: dashboard.php"); 
        exit;
    }
}

// Fetch all motorcycles
$stmt = $pdo->query("SELECT * FROM motorcycles ORDER BY id DESC");
$motorcycles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>MotoShop Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background:#111; color:#fff; margin:0; }
        
        /* Updated Navbar */
        .navbar { 
            background:#000; 
            padding:0 30px; 
            display:flex; 
            justify-content:space-between; 
            align-items:center; 
            height: 70px;
            border-bottom: 1px solid #333;
        }
        .logo { font-size:22px; font-weight:bold; color: #e63946; }
        
        /* Navigation Links */
        .nav-container { display: flex; align-items: center; gap: 40px; }
        .nav-menu { list-style: none; display: flex; margin: 0; padding: 0; gap: 20px; }
        .nav-menu a { 
            color: #aaa; 
            text-decoration: none; 
            font-size: 15px; 
            font-weight: 500;
            transition: 0.3s;
            padding: 5px 0;
        }
        .nav-menu a:hover { color: #fff; }
        
        /* This is the red color logic for the active page */
        .nav-menu a.active { 
            color: #e63946; 
            border-bottom: 2px solid #e63946;
        }

        .user-meta { display: flex; align-items: center; gap: 20px; border-left: 1px solid #333; padding-left: 20px; }
        .logout { background:#e63946; border:none; color:#fff; padding:8px 15px; border-radius:4px; cursor:pointer; font-weight: bold; }
        .logout:hover { background: #c1121f; }

        .container { padding:30px; }
        h2 { margin-bottom:20px; border-left: 4px solid #e63946; padding-left: 15px; }

        /* Forms & Cards */
        .add-form { background:#222; padding:20px; border-radius:8px; margin-bottom:40px; width:400px; }
        .add-form input { width:90%; padding:10px; margin:8px 0; border-radius:4px; border:1px solid #444; background: #333; color: #fff; }
        .add-form button { background:#e63946; color:#fff; border:none; padding:12px; width:100%; border-radius:4px; cursor:pointer; font-size: 16px; }
        
        .cards { display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:25px; }
        .card { background:#fff; color:#000; border-radius:12px; text-align:center; padding:15px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .card img { width:100%; height:180px; object-fit:cover; border-radius:8px; }
        .card h3 { margin: 15px 0 5px 0; }
        .price { color:#e63946; font-size: 1.2rem; font-weight:bold; margin-top:5px; }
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
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION["username"] ?? 'Admin'); ?></strong></span>
            <form method="post" action="logout.php" style="margin:0;">
                <button class="logout">Logout</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <section id="add-motor-section">
        <h2>Add New Motorcycle</h2>
        <div class="add-form">
            <?php if ($add_error) echo "<p style='color:#e63946;'>$add_error</p>"; ?>
            <form method="post">
                <input type="text" name="motor_name" placeholder="Motorcycle Name" required>
                <input type="text" name="motor_price" placeholder="Price" required>
                <input type="text" name="motor_image" placeholder="Image URL" required>
                <button type="submit" name="add_motor">Add to Collection</button>
            </form>
        </div>
    </section>

    <section id="display-section">
        <h2>Available Motorcycles</h2>
        <div class="cards">
            <?php if (count($motorcycles) === 0): ?>
                <p>No motorcycles available yet.</p>
            <?php else: ?>
                <?php foreach ($motorcycles as $motor): ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($motor['name']); ?></h3>
                        <img src="<?= htmlspecialchars($motor['image']); ?>" alt="bike">
                        <p class="price">$<?= number_format($motor['price'], 2); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

</body>
</html>