<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$id = intval($_GET['id']);

$req = $conn->query("SELECT * FROM purchase_requests WHERE Request_ID=$id")->fetch_assoc();
if(!$req) die("Request not found");

$car_id      = $req['Car_ID'];
$customer_id = $req['Customer_ID'];

$car      = $conn->query("SELECT * FROM Car WHERE Car_ID=$car_id")->fetch_assoc();
$car_name = $car['Make'] . ' ' . $car['Model'] . ' (' . $car['Year'] . ')';

$conn->query("UPDATE purchase_requests SET Status='Rejected' WHERE Request_ID=$id");

$message = "Your purchase request for $car_name has been REJECTED.";
$stmt = $conn->prepare("INSERT INTO notifications (customer_id, message) VALUES (?, ?)");
$stmt->bind_param("is", $customer_id, $message);
$stmt->execute();

header("Location: admin_dashboard.php");
exit;
