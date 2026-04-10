<?php
include 'check_auth.php';
include 'config.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTCART_POS - Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🛒 SMARTCART_POS System</h1>
        <p>Sales Analytics Reports</p>
    </div>
    
    <div class="nav">
        <a href="index.php">Dashboard</a>
        <a href="new_sale.php">New Sale</a>
        <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="inventory.php">Inventory</a>
            <a href="users.php">Users</a>
        <?php endif; ?>
        <a href="reports.php" class="active">Reports</a>
        <a href="logout.php" style="background: #f56565; color: white;">Logout</a>
    </div>
    
    <div class="container">
        <div class="filter-section">
            <h3>📅 Filter Reports</h3>
            <form method="GET" class="filter-form">
                <div class="form-group"><label>Start Date</label><input type="date" name="start_date" value="<?php echo $start_date; ?>"></div>
                <div class="form-group"><label>End Date</label><input type="date" name="end_date" value="<?php echo $end_date; ?>"></div>
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </form>
        </div>
        
        <?php
        $query = "SELECT COUNT(*) as total_transactions, SUM(total_amount) as total_revenue, AVG(total_amount) as avg_transaction, MAX(total_amount) as max_transaction 
                  FROM transactions WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'";
        $result = mysqli_query($conn, $query);
        $summary = mysqli_fetch_assoc($result);
        
        $query = "SELECT DATE(transaction_date) as date, SUM(total_amount) as daily_total, COUNT(*) as transaction_count
                  FROM transactions WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'
                  GROUP BY DATE(transaction_date) ORDER BY date DESC";
        $daily_sales = mysqli_query($conn, $query);
        
        $query = "SELECT p.name, SUM(ti.quantity) as total_sold, SUM(ti.quantity * ti.price_at_sale) as revenue
                  FROM transaction_items ti JOIN products p ON ti.product_id = p.product_id
                  JOIN transactions t ON ti.transaction_id = t.transaction_id
                  WHERE DATE(t.transaction_date) BETWEEN '$start_date' AND '$end_date'
                  GROUP BY p.product_id ORDER BY revenue DESC LIMIT 10";
        $best_sellers = mysqli_query($conn, $query);
        
        $max_revenue = 0;
        $best_sellers_data = [];
        while($row = mysqli_fetch_assoc($best_sellers)) {
            $best_sellers_data[] = $row;
            if($row['revenue'] > $max_revenue) $max_revenue = $row['revenue'];
        }
        ?>
        
        <div class="summary-stats">
            <div class="stat-card"><h4>Total Transactions</h4><div class="value"><?php echo $summary['total_transactions'] ?? 0; ?></div></div>
            <div class="stat-card"><h4>Total Revenue</h4><div class="value">KES <?php echo number_format($summary['total_revenue'] ?? 0, 2); ?></div></div>
            <div class="stat-card"><h4>Average Transaction</h4><div class="value">KES <?php echo number_format($summary['avg_transaction'] ?? 0, 2); ?></div></div>
            <div class="stat-card"><h4>Highest Sale</h4><div class="value">KES <?php echo number_format($summary['max_transaction'] ?? 0, 2); ?></div></div>
        </div>
        
        <div class="report-section">
            <h3>📈 Daily Sales Trend</h3>
            <?php if(mysqli_num_rows($daily_sales) > 0): ?>
                <table><thead><tr><th>Date</th><th>Transactions</th><th>Revenue (KES)</th></tr></thead><tbody>
                <?php while($row = mysqli_fetch_assoc($daily_sales)): ?>
                    <tr><td><?php echo date('d M Y', strtotime($row['date'])); ?></td><td><?php echo $row['transaction_count']; ?></td><td>KES <?php echo number_format($row['daily_total'], 2); ?></td></tr>
                <?php endwhile; ?>
                </tbody></table>
            <?php else: ?>
                <p>No sales data for this period.</p>
            <?php endif; ?>
        </div>
        
        <div class="report-section">
            <h3>🏆 Top Selling Products</h3>
            <?php if(count($best_sellers_data) > 0): ?>
                <div class="bar-chart">
                    <?php foreach($best_sellers_data as $item): 
                        $bar_width = $max_revenue > 0 ? ($item['revenue'] / $max_revenue) * 100 : 0; ?>
                        <div class="bar-item">
                            <div class="bar-label"><?php echo $item['name']; ?></div>
                            <div class="bar" style="width: <?php echo max($bar_width, 5); ?>%;">KES <?php echo number_format($item['revenue'], 2); ?></div>
                            <div>(<?php echo $item['total_sold']; ?> sold)</div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <table><thead><tr><th>Product</th><th>Quantity Sold</th><th>Revenue (KES)</th></tr></thead><tbody>
                <?php foreach($best_sellers_data as $item): ?>
                    <tr><td><?php echo $item['name']; ?></td><td><?php echo $item['total_sold']; ?></td><td>KES <?php echo number_format($item['revenue'], 2); ?></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            <?php else: ?>
                <p>No sales data available for this period.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>