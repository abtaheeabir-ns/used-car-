<?php
$pageTitle = 'Cars';
include 'header.php';

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$editing = false;

if($role == 'admin'){
    if(isset($_POST['add'])){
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

        $stmt = $conn->prepare("INSERT INTO Car (Make, Model, Year, Price, Status, Image, Mileage, Fuel_Type, Transmission, Car_Condition, Description) VALUES (?,?,?,?, 'Available', ?,?,?,?,?,?)");
        $stmt->bind_param("ssidssssss", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['price'], $imageName, $_POST['mileage'], $_POST['fuel_type'], $_POST['transmission'], $_POST['condition'], $_POST['description']);
        $stmt->execute();
        header("Location: cars.php"); exit;
    }

    if(isset($_POST['save'])){
        $id = intval($_POST['id']);
        $current = $conn->query("SELECT Image FROM Car WHERE Car_ID=$id")->fetch_assoc();
        $imageName = $current['Image'];

        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if(in_array($ext, $allowed)){
                if(!is_dir('uploads')) mkdir('uploads');
                $imageName = time().'_'.rand(1000,9999).'.'.$ext;
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$imageName);
            }
        }

        $stmt = $conn->prepare("UPDATE Car SET Make=?, Model=?, Year=?, Price=?, Status=?, Image=?, Mileage=?, Fuel_Type=?, Transmission=?, Car_Condition=?, Description=? WHERE Car_ID=?");
        $stmt->bind_param("ssidsssssssi", $_POST['make'], $_POST['model'], $_POST['year'], $_POST['price'], $_POST['status'], $imageName, $_POST['mileage'], $_POST['fuel_type'], $_POST['transmission'], $_POST['condition'], $_POST['description'], $_POST['id']);
        $stmt->execute();
        header("Location: cars.php"); exit;
    }

    if(isset($_GET['edit'])){
        $editing = true;
        $id = intval($_GET['edit']);
        $row = $conn->query("SELECT * FROM Car WHERE Car_ID=$id")->fetch_assoc();
    }

    if(isset($_GET['delete'])){
        $id = intval($_GET['delete']);
        $conn->query("DELETE FROM Car WHERE Car_ID=$id");
        header("Location: cars.php"); exit;
    }
}

if($role == 'customer' && isset($_POST['request_buy'])){
    $car_id = intval($_POST['car_id']);
    $customer_id = $_SESSION['customer_id'];

    $check = $conn->prepare("SELECT * FROM purchase_requests WHERE Car_ID=? AND Customer_ID=? AND Status='Pending'");
    $check->bind_param("ii", $car_id, $customer_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $msg_error = "You already have a pending request for this car.";
    } else {
        $stmt = $conn->prepare("INSERT INTO purchase_requests (Car_ID, Customer_ID) VALUES (?,?)");
        $stmt->bind_param("ii", $car_id, $customer_id);
        $stmt->execute();
        $msg_success = "Buy request submitted successfully!";
    }
}

if($role == 'admin'){
    $cars = $conn->query("SELECT * FROM Car ORDER BY Car_ID DESC");
} else {
    $cars = $conn->query("SELECT * FROM Car WHERE Status='Available' ORDER BY Car_ID DESC");
}
?>

<style>
.car-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}
.car-card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.12);
    transition:0.3s;
}
.car-card:hover{transform:translateY(-6px)}
.car-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}
.car-card .info{padding:15px}
.badge{
    display:inline-block;
    background:#28a745;
    color:#fff;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    margin-bottom:10px;
}
</style>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;"><?= $role == 'admin' ? 'Manage Cars' : 'Available Cars' ?></h2><p class="muted" style="margin:0;">Explore listings with a cleaner modern layout.</p></div>

<?php if(isset($msg_success)): ?>
<p class="message-box success-message"><?= htmlspecialchars($msg_success) ?></p>
<?php endif; ?>

<?php if(isset($msg_error)): ?>
<p class="message-box error-message"><?= htmlspecialchars($msg_error) ?></p>
<?php endif; ?>

<?php if($role == 'admin'): ?>
<div class="card" style="margin-bottom:20px;">
    <h3><?= $editing ? 'Edit Car' : 'Add New Car' ?></h3>
    <form method="post" enctype="multipart/form-data">
        <?php if($editing): ?>
            <input type="hidden" name="id" value="<?= $row['Car_ID'] ?>">
        <?php endif; ?>

        <input type="text" name="make" placeholder="Make" required value="<?= $editing ? htmlspecialchars($row['Make']) : '' ?>">
        <input type="text" name="model" placeholder="Model" required value="<?= $editing ? htmlspecialchars($row['Model']) : '' ?>">
        <input type="number" name="year" placeholder="Year" required value="<?= $editing ? $row['Year'] : '' ?>">
        <input type="number" step="0.01" name="price" placeholder="Price" required value="<?= $editing ? $row['Price'] : '' ?>">
        <input type="text" name="mileage" placeholder="Mileage" value="<?= $editing ? htmlspecialchars($row['Mileage']) : '' ?>">

        <select name="fuel_type" required>
            <option value="">Fuel Type</option>
            <?php foreach(['Petrol','Diesel','Hybrid','Electric'] as $f): ?>
            <option value="<?= $f ?>" <?= $editing && $row['Fuel_Type']==$f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
        </select>

        <select name="transmission" required>
            <option value="">Transmission</option>
            <?php foreach(['Automatic','Manual'] as $t): ?>
            <option value="<?= $t ?>" <?= $editing && $row['Transmission']==$t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <select name="condition" required>
            <option value="">Condition</option>
            <?php foreach(['Excellent','Good','Average'] as $c): ?>
            <option value="<?= $c ?>" <?= $editing && $row['Car_Condition']==$c ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>

        <?php if($editing): ?>
        <select name="status" required>
            <option value="Available" <?= $row['Status']=='Available' ? 'selected' : '' ?>>Available</option>
            <option value="Sold" <?= $row['Status']=='Sold' ? 'selected' : '' ?>>Sold</option>
        </select>
        <?php endif; ?>

        <textarea name="description" placeholder="Description"><?= $editing ? htmlspecialchars($row['Description']) : '' ?></textarea>
        <label><b>Car Image</b></label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" name="<?= $editing ? 'save' : 'add' ?>" style="background:#28a745;color:white;border:none;padding:10px;border-radius:5px;">
            <?= $editing ? 'Save Changes' : 'Add Car' ?>
        </button>
    </form>
</div>
<?php endif; ?>

<div class="car-grid">
<?php
$car_count = 0;
while($c = $cars->fetch_assoc()):
$car_count++;
?>
    <div class="car-card">
        <img src="<?= !empty($c['Image']) ? 'uploads/'.htmlspecialchars($c['Image']) : 'images/no-car.png' ?>" alt="Car Image">
        <div class="info">
            <span class="badge"><?= htmlspecialchars($c['Status']) ?></span>
            <h3><?= htmlspecialchars($c['Make'].' '.$c['Model']) ?></h3>
            <p><strong>Year:</strong> <?= htmlspecialchars($c['Year']) ?></p>
            <p><strong>Price:</strong> $<?= number_format($c['Price'],2) ?></p>
            <p><strong>Mileage:</strong> <?= htmlspecialchars($c['Mileage']) ?></p>
            <p><strong>Fuel:</strong> <?= htmlspecialchars($c['Fuel_Type']) ?></p>
            <p><strong>Transmission:</strong> <?= htmlspecialchars($c['Transmission']) ?></p>
            <p><strong>Condition:</strong> <?= htmlspecialchars($c['Car_Condition']) ?></p>
            <p><?= htmlspecialchars($c['Description']) ?></p>

            <?php if($role == 'admin'): ?>
                <a href="?edit=<?= $c['Car_ID'] ?>" class="edit-btn">Edit</a>
                <a href="?delete=<?= $c['Car_ID'] ?>" class="delete-btn" onclick="return confirm('Delete this car?')">Delete</a>
            <?php else: ?>
                <form method="post" style="margin-top:10px;">
                    <input type="hidden" name="car_id" value="<?= $c['Car_ID'] ?>">
                    <button type="submit" name="request_buy" style="background:#007bff;color:white;border:none;padding:10px 16px;border-radius:6px;">
                        Request to Buy
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php if($car_count == 0): ?>
<p style="text-align:center; margin-top:30px; color:#777;">No cars found.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>
