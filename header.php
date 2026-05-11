<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
$role = $_SESSION['role'];

$unread_count = 0;
if($role == 'customer' && isset($_SESSION['customer_id'])){
    $conn_notif = new mysqli('localhost','root','','used_car_system');
    $unread_count = $conn_notif->query(
        "SELECT COUNT(*) AS cnt FROM notifications WHERE customer_id=".$_SESSION['customer_id']." AND is_read=0"
    )->fetch_assoc()['cnt'];
    $conn_notif->close();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Used Car System') ?></title>
<link rel="stylesheet" href="assets_style.css">
</head>
<body>
<div class="container">
<nav>
    <a href="index.php">Home</a>

    <?php if($role == 'admin'): ?>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="cars.php">Cars</a>
        <a href="sell_requests_admin.php">Seller Requests</a>
        <a href="customer.php">Customers</a>
        <a href="dealer.php">Dealers</a>
        <a href="transaction.php">Transactions</a>
    <?php endif; ?>

    <?php if($role == 'customer'): ?>
        <a href="customer_dashboard.php">Dashboard</a>
        <a href="cars.php">Buy Car</a>
        <a href="sell_car.php">Sell Car</a>
        <a href="notifications.php">Notifications<?php if($unread_count > 0): ?><span style="background:#ef4444;color:white;border-radius:999px;padding:2px 8px;font-size:11px;margin-left:6px;"><?= $unread_count ?></span><?php endif; ?></a>
    <?php endif; ?>

    <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username'] ?? '') ?>)</a>
</nav>
<hr>
