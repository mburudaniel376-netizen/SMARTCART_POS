<?php
include 'check_auth.php';
include 'config.php';
session_start();

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $product_id");
    $product = mysqli_fetch_assoc($result);
    
    if ($product && $product['quantity_in_stock'] >= $quantity) {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = ['product_id' => $product_id, 'name' => $product['name'], 'price' => $product['price'], 'quantity' => $quantity];
        }
        $message = "Item added to cart!";
    } else { $error = "Not enough stock!"; }
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

if (isset($_POST['complete_sale'])) {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) { $total += $item['price'] * $item['quantity']; }
    
    mysqli_query($conn, "INSERT INTO transactions (total_amount) VALUES ($total)");
    $transaction_id = mysqli_insert_id($conn);
    
    foreach ($_SESSION['cart'] as $item) {
        mysqli_query($conn, "INSERT INTO transaction_items (transaction_id, product_id, quantity, price_at_sale) 
                  VALUES ($transaction_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})");
        mysqli_query($conn, "UPDATE products SET quantity_in_stock = quantity_in_stock - {$item['quantity']} WHERE product_id = {$item['product_id']}");
    }
    
    $_SESSION['cart'] = [];
    $success = "Sale completed successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTCART_POS - New Sale</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🛒 SMARTCART_POS System</h1>
        <p>New Transaction | Logged in as: <?php echo htmlspecialchars($_SESSION['user_name']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</p>
    </div>
    
    <div class="nav">
        <a href="index.php">Dashboard</a>
        <a href="new_sale.php" class="active">New Sale</a>
        <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="inventory.php">Inventory</a>
            <a href="users.php">Users</a>
        <?php endif; ?>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="background: #f56565; color: white;">Logout</a>
    </div>
    
    <div class="container">
        <?php if(isset($message)): ?><div class="message"><?php echo $message; ?></div><?php endif; ?>
        <?php if(isset($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        <?php if(isset($success)): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        
        <div class="sale-container">
            <div class="products-list">
                <h3>📦 Products</h3>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products WHERE quantity_in_stock > 0 ORDER BY name");
                if(mysqli_num_rows($result) > 0) {
                    while($product = mysqli_fetch_assoc($result)) {
                        echo '<div class="product-item"><div><strong>' . $product['name'] . '</strong><br><small>KES ' . number_format($product['price'], 2) . ' | Stock: ' . $product['quantity_in_stock'] . '</small></div>';
                        echo '<form method="POST" style="display: flex; gap: 0.5rem;"><input type="hidden" name="product_id" value="' . $product['product_id'] . '">';
                        echo '<input type="number" name="quantity" value="1" min="1" max="' . $product['quantity_in_stock'] . '" class="quantity-input">';
                        echo '<button type="submit" name="add_to_cart" class="btn btn-primary">Add</button></form></div>';
                    }
                } else { echo '<p>No products available. Please contact administrator.</p>'; }
                ?>
            </div>
            
            <div class="cart-items">
                <h3>🛒 Shopping Cart</h3>
                <?php if(empty($_SESSION['cart'])): ?>
                    <p>Cart is empty. Add items from the left.</p>
                <?php else: 
                    $total = 0;
                    foreach($_SESSION['cart'] as $index => $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <strong><?php echo $item['name']; ?></strong><br>
                                <?php echo $item['quantity']; ?> x KES <?php echo number_format($item['price'], 2); ?>
                                = <span class="cart-item-price">KES <?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <a href="?remove=<?php echo $index; ?>" class="remove-link" onclick="return confirm('Remove this item?')">Remove</a>
                        </div>
                    <?php endforeach; ?>
                    <div class="total-amount">Total: KES <?php echo number_format($total, 2); ?></div>
                    <form method="POST"><button type="submit" name="complete_sale" class="btn btn-success btn-block" onclick="return confirm('Complete this sale?')">✅ Complete Sale</button></form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>