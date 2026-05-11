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

$stmt = $conn->prepare("INSERT INTO Car
    (Make, Model, Year, Price, Status, Image, Mileage, Fuel_Type, Transmission, Car_Condition, Description)
    VALUES (?,?,?,?,'Available',?,?,?,?,?,?)");

$stmt->bind_param(
    "ssidssssss",
    $req['Make'],
    $req['Model'],
    $req['Year'],
    $req['Price'],
    $req['Image'],
    $req['Mileage'],
    $req['Fuel_Type'],
    $req['Transmission'],
    $req['Car_Condition'],
    $req['Description']
);
$stmt->execute();

$conn->query("UPDATE sell_requests SET Status='Approved' WHERE Sell_Request_ID=$id");

$message = "Your sell request for {$req['Make']} {$req['Model']} ({$req['Year']}) has been approved.";
$stmt2 = $conn->prepare("INSERT INTO notifications (customer_id, message) VALUES (?,?)");
$stmt2->bind_param("is", $req['Customer_ID'], $message);
$stmt2->execute();

header("Location: sell_requests_admin.php");
exit;
