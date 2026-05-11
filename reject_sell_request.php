<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Access denied.");
}

$conn = new mysqli('localhost','root','','used_car_system');
if($conn->connect_error) die("DB Error");

$id = intval($_GET['id']);
$req = $conn->query("SELECT * FROM sell_requests WHERE Sell_Request_ID=$id")->fetch_assoc();
if(!$req) die("Request not found");

$conn->query("UPDATE sell_requests SET Status='Rejected' WHERE Sell_Request_ID=$id");

$message = "Your sell request for {$req['Make']} {$req['Model']} ({$req['Year']}) was rejected.";
$stmt = $conn->prepare("INSERT INTO notifications (customer_id, message) VALUES (?,?)");
$stmt->bind_param("is", $req['Customer_ID'], $message);
$stmt->execute();

header("Location: sell_requests_admin.php");
exit;
