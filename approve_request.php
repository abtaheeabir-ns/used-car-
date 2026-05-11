<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php"); exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if($conn->connect_error) die("DB Error");

$id = intval($_GET['id']);

$req = $conn->query("SELECT * FROM purchase_requests WHERE Request_ID=$id")->fetch_assoc();
if(!$req) die("Request not found");

$car_id      = $req['Car_ID'];
$customer_id = $req['Customer_ID'];

$car      = $conn->query("SELECT * FROM Car WHERE Car_ID=$car_id")->fetch_assoc();
$price    = $car['Price'];
$car_name = $car['Make'] . ' ' . $car['Model'] . ' (' . $car['Year'] . ')';

$date      = date('Y-m-d');
$payment   = 'Cash';
$dealer_id = 1;

$stmt = $conn->prepare("INSERT INTO Transaction (Car_ID, Customer_ID, Dealer_ID, Date_of_Sale, Sale_Price, Payment_Method) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("iiisds", $car_id, $customer_id, $dealer_id, $date, $price, $payment);
$stmt->execute();

$conn->query("UPDATE Car SET Status='Sold' WHERE Car_ID=$car_id");
$conn->query("UPDATE purchase_requests SET Status='Approved' WHERE Request_ID=$id");

$message = "Your purchase request for " . $car_name . " has been APPROVED! Price: $" . number_format($price, 2);
$stmt2 = $conn->prepare("INSERT INTO notifications (customer_id, message) VALUES (?,?)");
$stmt2->bind_param("is", $customer_id, $message);
$stmt2->execute();

$conn->close();
header("Location: admin_dashboard.php");
exit;
?>
