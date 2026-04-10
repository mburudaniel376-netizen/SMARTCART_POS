<?php
include 'check_auth.php';
if($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }
include 'config.php';

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    if(mysqli_query($conn, "INSERT INTO products (name, price, quantity_in_stock) VALUES ('$name', $price, $quantity)")) {
        $success = "Product added successfully!";
    } else { $error = "Error: " . mysqli_error($conn); }
}

if (isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    if(mysqli_query($conn, "UPDATE products SET name='$name', price=$price, quantity_in_stock=$quantity WHERE product_id=$id")) {
        $success = "Product updated successfully!";
    } else { $error = "Error: " . mysqli_error($conn); }
}

if (isset($_GET['delete'])) {
    if(mysqli_query($conn, "DELETE FROM products WHERE product_id=" . $_GET['delete'])) {
        $success = "Product deleted successfully!";
    } else { $error = "Error: " . mysqli_error($conn); }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTCART_POS - Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>🛒 SMARTCART_POS System</h1>
        <p>Inventory Management</p>
    </div>
    
    <div class="nav">
        <a href="index.php">Dashboard</a>
        <a href="new_sale.php">New Sale</a>
        <a href="inventory.php" class="active">Inventory</a>
        <a href="users.php">Users</a>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="background: #f56565; color: white;">Logout</a>
    </div>
    
    <div class="container">
        <?php if(isset($success)): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if(isset($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        
        <div class="inventory-container">
            <div class="add-product-form">
                <h3>➕ Add New Product</h3>
                <form method="POST">
                    <div class="form-group"><label>Product Name</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Price (KES)</label><input type="number" step="0.01" name="price" required></div>
                    <div class="form-group"><label>Initial Stock</label><input type="number" name="quantity" required></div>
                    <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                </form>
            </div>
            
            <div class="product-list">
                <h3>📋 Product List</h3>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products ORDER BY name");
                if(mysqli_num_rows($result) > 0) {
                    echo '<table><thead><tr><th>ID</th><th>Name</th><th>Price (KES)</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
                    while($product = mysqli_fetch_assoc($result)) {
                        $status = $product['quantity_in_stock'] < 10 ? 'Low Stock' : 'In Stock';
                        $status_color = $product['quantity_in_stock'] < 10 ? '#f56565' : '#48bb78';
                        echo '<tr>';
                        echo '<td>' . $product['product_id'] . '</td>';
                        echo '<td>' . $product['name'] . '</td>';
                        echo '<td>' . number_format($product['price'], 2) . '</td>';
                        echo '<td>' . $product['quantity_in_stock'] . '</td>';
                        echo '<td><span style="color: ' . $status_color . ';">' . $status . '</span></td>';
                        echo '<td class="action-buttons">';
                        echo '<button onclick="editProduct(' . $product['product_id'] . ', \'' . addslashes($product['name']) . '\', ' . $product['price'] . ', ' . $product['quantity_in_stock'] . ')" class="btn btn-primary btn-sm">Edit</button>';
                        echo '<a href="?delete=' . $product['product_id'] . '" onclick="return confirm(\'Are you sure?\')" class="btn btn-danger btn-sm">Delete</a>';
                        echo '</td></tr>';
                    }
                    echo '</tbody> </table>';
                } else { echo '<p>No products found.</p>'; }
                ?>
            </div>
        </div>
    </div>
    
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>✏️ Edit Product</h3>
            <form method="POST">
                <input type="hidden" name="product_id" id="edit_id">
                <div class="form-group"><label>Product Name</label><input type="text" name="name" id="edit_name" required></div>
                <div class="form-group"><label>Price (KES)</label><input type="number" step="0.01" name="price" id="edit_price" required></div>
                <div class="form-group"><label>Stock Quantity</label><input type="number" name="quantity" id="edit_quantity" required></div>
                <div class="modal-buttons"><button type="submit" name="update_product" class="btn btn-primary">Update</button><button type="button" onclick="closeModal()" class="btn btn-danger">Cancel</button></div>
            </form>
        </div>
    </div>
    
    <script>
        function editProduct(id, name, price, quantity) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeModal() { document.getElementById('editModal').style.display = 'none'; }
        window.onclick = function(event) { if (event.target == document.getElementById('editModal')) closeModal(); }
    </script>
</body>
</html>