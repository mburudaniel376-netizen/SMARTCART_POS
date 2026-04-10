<?php
$conn = mysqli_connect('localhost', 'root', '');
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

echo "<!DOCTYPE html><html><head><title>SMARTCART_POS - Database Setup</title>";
echo "<style>body{font-family:'Segoe UI';background:#f4f6f9;margin:50px}.container{max-width:800px;margin:auto;background:white;padding:30px;border-radius:10px}.success{color:#48bb78}.error{color:#f56565}.btn{background:#667eea;color:white;padding:10px20px;text-decoration:none;border-radius:5px;display:inline-block;margin-top:20px}</style></head><body>";
echo "<div class='container'><h1>🛒 SMARTCART_POS Database Setup</h1>";

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS smartcart_db");
echo "<p class='success'>✅ Database 'smartcart_db' created</p>";

mysqli_select_db($conn, 'smartcart_db');

$sql = "CREATE TABLE IF NOT EXISTS products (
    product_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity_in_stock INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);
echo "<p class='success'>✅ Table 'products' created</p>";

$sql = "CREATE TABLE IF NOT EXISTS transactions (
    transaction_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL
)";
mysqli_query($conn, $sql);
echo "<p class='success'>✅ Table 'transactions' created</p>";

$sql = "CREATE TABLE IF NOT EXISTS transaction_items (
    item_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    transaction_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price_at_sale DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(transaction_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";
mysqli_query($conn, $sql);
echo "<p class='success'>✅ Table 'transaction_items' created</p>";

$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
$row = mysqli_fetch_assoc($check);
if ($row['count'] == 0) {
    $sql = "INSERT INTO products (name, price, quantity_in_stock) VALUES
    ('Milk (1L)', 120.00, 50),
    ('Bread', 65.00, 30),
    ('Sugar (1kg)', 180.00, 40),
    ('Cooking Oil (1L)', 350.00, 25),
    ('Rice (2kg)', 320.00, 35),
    ('Tea Leaves (250g)', 95.00, 45)";
    mysqli_query($conn, $sql);
    echo "<p class='success'>✅ Sample products inserted</p>";
}

echo "<hr><h3>Setup Complete!</h3>";
echo "<a href='login.php' class='btn'>Go to Login →</a>";
echo "</div></body></html>";
mysqli_close($conn);
?>