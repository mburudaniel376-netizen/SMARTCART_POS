<?php
include 'check_auth.php';
if($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTCART_POS - User Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🛒 SMARTCART_POS System</h1>
        <p>User Management</p>
    </div>
    
    <div class="nav">
        <a href="index.php">Dashboard</a>
        <a href="new_sale.php">New Sale</a>
        <a href="inventory.php">Inventory</a>
        <a href="users.php" class="active">Users</a>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="background: #f56565; color: white;">Logout</a>
    </div>
    
    <div class="container">
        <div class="report-section">
            <h3>👥 System Users</h3>
            <table>
                <thead><tr><th>Username</th><th>Full Name</th><th>Role</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td>admin</td><td>System Administrator</td><td><span style="background: #667eea; padding: 4px 12px; border-radius: 20px; color: white;">Admin</span></td><td><span style="color: #48bb78;">Active</span></td></tr>
                    <tr><td>cashier</td><td>Cashier User</td><td><span style="background: #48bb78; padding: 4px 12px; border-radius: 20px; color: white;">Cashier</span></td><td><span style="color: #48bb78;">Active</span></td></tr>
                </tbody>
            </table>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 10px;">
                <h4>📋 User Credentials:</h4>
                <p><strong>👑 Admin:</strong> Username: <code>admin</code> | Password: <code>admin123</code></p>
                <p><strong>💳 Cashier:</strong> Username: <code>cashier</code> | Password: <code>cashier123</code></p>
                <hr style="margin: 1rem 0;">
                <p><small>⚠️ Note: Cashiers cannot access Inventory and User Management pages.</small></p>
            </div>
        </div>
    </div>
</body>
</html>