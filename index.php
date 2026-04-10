<?php
include 'check_auth.php';
include 'config.php';

$user_role = $_SESSION['role'];
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTCART_POS - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .user-avatar { width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .role-badge { background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.85rem; }
        @media (max-width: 768px) { .welcome-section { flex-direction: column; text-align: center; gap: 1rem; } .user-info { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛒 SMARTCART_POS System</h1>
        <p>Digital Point-of-Sale Tracking and Sales Analytics</p>
    </div>
    
    <div class="nav">
        <a href="index.php" class="active">Dashboard</a>
        <a href="new_sale.php">New Sale</a>
        <?php if($user_role === 'admin'): ?>
            <a href="inventory.php">Inventory</a>
            <a href="users.php">Users</a>
        <?php endif; ?>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="background: #f56565; color: white;">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome-section">
            <div class="user-info">
                <div class="user-avatar"><?php echo $user_role === 'admin' ? '👑' : '💳'; ?></div>
                <div><h3>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h3><p><?php echo ucfirst($user_role); ?> | <?php echo date('l, F j, Y'); ?></p></div>
            </div>
            <div class="role-badge"><?php echo $user_role === 'admin' ? 'Administrator Access' : 'Cashier Access'; ?></div>
        </div>
        
        <?php
        $today = date('Y-m-d');
        $result = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM transactions WHERE DATE(transaction_date) = '$today'");
        $today_sales = mysqli_fetch_assoc($result);
        $today_total = $today_sales['total'] ?? 0;
        
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM transactions WHERE DATE(transaction_date) = '$today'");
        $today_trans = mysqli_fetch_assoc($result);
        
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
        $total_products = mysqli_fetch_assoc($result);
        
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE quantity_in_stock < 10");
        $low_stock = mysqli_fetch_assoc($result);
        ?>
        
        <div class="dashboard-cards">
            <div class="card"><h3>Today's Sales</h3><div class="amount">KES <?php echo number_format($today_total, 2); ?></div></div>
            <div class="card"><h3>Today's Transactions</h3><div class="amount"><?php echo $today_trans['count']; ?></div></div>
            <div class="card"><h3>Total Products</h3><div class="amount"><?php echo $total_products['count']; ?></div></div>
            <div class="card"><h3>Low Stock Items</h3><div class="amount"><?php echo $low_stock['count']; ?></div></div>
        </div>
        
        <div class="sales-table">
            <h3>📊 Top 5 Best Selling Items (This Week)</h3>
            <?php
            $week_start = date('Y-m-d', strtotime('-7 days'));
            $query = "SELECT p.name, SUM(ti.quantity) as total_sold, SUM(ti.quantity * ti.price_at_sale) as revenue
                      FROM transaction_items ti JOIN products p ON ti.product_id = p.product_id
                      JOIN transactions t ON ti.transaction_id = t.transaction_id
                      WHERE DATE(t.transaction_date) >= '$week_start'
                      GROUP BY p.product_id ORDER BY total_sold DESC LIMIT 5";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0) {
                echo '<table><thead><tr><th>Product</th><th>Quantity Sold</th><th>Revenue (KES)</th></tr></thead><tbody>';
                while($row = mysqli_fetch_assoc($result)) {
                    echo '<tr><td>' . $row['name'] . '</td><td>' . $row['total_sold'] . '</td><td>' . number_format($row['revenue'], 2) . '</td></tr>';
                }
                echo '</tbody></table>';
            } else {
                echo '<p style="padding: 1rem;">No sales data available for this week.</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>