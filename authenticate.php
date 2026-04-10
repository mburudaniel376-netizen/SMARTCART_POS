<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'smartcart_db');
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];
$role = $_POST['role'];

$users = [
    'admin' => ['username' => 'admin', 'password' => 'admin123', 'name' => 'System Administrator', 'role' => 'admin'],
    'cashier' => ['username' => 'cashier', 'password' => 'cashier123', 'name' => 'Cashier User', 'role' => 'cashier']
];

$authenticated = false;
$user_data = null;

foreach($users as $user) {
    if($user['username'] === $username && $user['password'] === $password && $user['role'] === $role) {
        $authenticated = true;
        $user_data = $user;
        break;
    }
}

if($authenticated) {
    $_SESSION['user_id'] = $user_data['username'];
    $_SESSION['username'] = $user_data['username'];
    $_SESSION['user_name'] = $user_data['name'];
    $_SESSION['role'] = $user_data['role'];
    $_SESSION['logged_in'] = true;
    header("Location: index.php");
    exit();
} else {
    header("Location: login.php?error=" . urlencode("Invalid username, password, or role selected"));
    exit();
}
?>