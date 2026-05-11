<?php
$pageTitle = 'Sell My Car';
include 'header.php';

if($role != 'customer'){
    echo "<p style='color:red;'>Access denied.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if($conn->connect_error) die("DB Error");

if(isset($_POST['submit_sell_request'])){
    $customer_id   = $_SESSION['customer_id'];
    $make          = $_POST['make'];
    $model         = $_POST['model'];
    $year          = $_POST['year'];
    $price         = $_POST['price'];
    $mileage       = $_POST['mileage'];
    $fuel_type     = $_POST['fuel_type'];
    $transmission  = $_POST['transmission'];
    $condition     = $_POST['condition'];
    $description   = $_POST['description'];

    $imageName = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if(in_array($ext, $allowed)){
            if(!is_dir('uploads')) mkdir('uploads');
            $imageName = time().'_'.rand(1000,9999).'.'.$ext;
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$imageName);
        }
    }

    $stmt = $conn->prepare("INSERT INTO sell_requests
        (Customer_ID, Make, Model, Year, Price, Mileage, Fuel_Type, Transmission, Car_Condition, Description, Image)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param(
        "issidssssss",
        $customer_id, $make, $model, $year, $price, $mileage, $fuel_type, $transmission, $condition, $description, $imageName
    );

    if($stmt->execute()){
        $success = "Your sell request has been sent to admin.";
    } else {
        $error = "Something went wrong.";
    }
}
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">Sell My Car</h2></div>

<?php if(isset($success)) echo "<p class='message-box success-message'><strong>Success:</strong> ".htmlspecialchars($success)."</p>"; ?>
<?php if(isset($error)) echo "<p class='message-box error-message'><strong>Error:</strong> ".htmlspecialchars($error)."</p>"; ?>

<div class="card">
<form method="post" enctype="multipart/form-data">
    <input type="text" name="make" placeholder="Car Make" required>
    <input type="text" name="model" placeholder="Car Model" required>
    <input type="number" name="year" placeholder="Year" required>
    <input type="number" step="0.01" name="price" placeholder="Expected Price" required>
    <input type="text" name="mileage" placeholder="Mileage">

    <select name="fuel_type" required>
        <option value="">Select Fuel Type</option>
        <option>Petrol</option>
        <option>Diesel</option>
        <option>Hybrid</option>
        <option>Electric</option>
    </select>

    <select name="transmission" required>
        <option value="">Select Transmission</option>
        <option>Automatic</option>
        <option>Manual</option>
    </select>

    <select name="condition" required>
        <option value="">Select Condition</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
    </select>

    <textarea name="description" placeholder="Car description" rows="5"></textarea>
    <label><b>Upload Car Image</b></label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>

    <button type="submit" name="submit_sell_request" style="background:#28a745;color:white;border:none;padding:12px 20px;border-radius:6px;">
        Submit Sell Request
    </button>
</form>
</div>

<?php include 'footer.php'; ?>
