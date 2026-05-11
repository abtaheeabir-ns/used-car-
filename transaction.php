<?php
$pageTitle = 'Manage Transactions';
include 'header.php';

if($role!='admin'){
    echo "<p style='color:red;'>Access denied. Only admin can view transactions.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$customers = $conn->query("SELECT Customer_ID, Name FROM Customer");
$dealers = $conn->query("SELECT Dealer_ID, Name FROM Dealer");

$editing = false;
if (isset($_POST['save'])) {
    $stmt = $conn->prepare("UPDATE Transaction SET Car_ID=?,Customer_ID=?,Dealer_ID=?,Date_of_Sale=?,Sale_Price=?,Payment_Method=? WHERE Transaction_ID=?");
    $stmt->bind_param("iiisdsi", $_POST['car_id'], $_POST['customer_id'], $_POST['dealer_id'], $_POST['date'], $_POST['price'], $_POST['payment'], $_POST['id']);
    $stmt->execute();
}
if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO Transaction (Car_ID,Customer_ID,Dealer_ID,Date_of_Sale,Sale_Price,Payment_Method) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("iiisds", $_POST['car_id'], $_POST['customer_id'], $_POST['dealer_id'], $_POST['date'], $_POST['price'], $_POST['payment']);
    $stmt->execute();
    $conn->query("UPDATE Car SET Status='Sold' WHERE Car_ID=" . intval($_POST['car_id']));
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $car_id = $conn->query("SELECT Car_ID FROM Transaction WHERE Transaction_ID=$id")->fetch_assoc()['Car_ID'];
    $stmt = $conn->prepare("DELETE FROM Transaction WHERE Transaction_ID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $conn->query("UPDATE Car SET Status='Available' WHERE Car_ID=" . intval($car_id));
}
if (isset($_GET['edit'])) {
    $editing = true;
    $id = intval($_GET['edit']);
    $row = $conn->query("SELECT * FROM Transaction WHERE Transaction_ID=$id")->fetch_assoc();
}

$result = $conn->query("
  SELECT t.Transaction_ID, c.Make, c.Model,
         cu.Name AS Customer, d.Name AS Dealer,
         t.Date_of_Sale, t.Sale_Price, t.Payment_Method
  FROM Transaction t
  JOIN Car c ON t.Car_ID = c.Car_ID
  JOIN Customer cu ON t.Customer_ID = cu.Customer_ID
  JOIN Dealer d ON t.Dealer_ID = d.Dealer_ID
  ORDER BY t.Transaction_ID DESC");
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">Transaction Management</h2></div>

<h3><?= $editing ? 'Edit Transaction' : 'Add New Transaction' ?></h3>
<form method="post" class="card">
<?php if($editing): ?><input type="hidden" name="id" value="<?= $row['Transaction_ID'] ?>"><?php endif; ?>

<select name="car_id" required>
<option value="">Select Car</option>
<?php
$allCars = $conn->query("SELECT Car_ID,Make,Model,Year FROM Car");
while ($c = $allCars->fetch_assoc()):
$sel = $editing && $row['Car_ID']==$c['Car_ID'] ? 'selected' : '';
?>
<option value="<?= $c['Car_ID'] ?>" <?= $sel ?>><?= htmlspecialchars("{$c['Make']} {$c['Model']} ({$c['Year']})") ?></option>
<?php endwhile; ?>
</select>

<select name="customer_id" required>
<option value="">Select Customer</option>
<?php while ($c=$customers->fetch_assoc()): ?>
<option value="<?= $c['Customer_ID'] ?>" <?= $editing && $row['Customer_ID']==$c['Customer_ID']?'selected':'' ?>>
<?= htmlspecialchars($c['Name']) ?>
</option>
<?php endwhile; ?>
</select>

<select name="dealer_id" required>
<option value="">Select Dealer</option>
<?php while ($d=$dealers->fetch_assoc()): ?>
<option value="<?= $d['Dealer_ID'] ?>" <?= $editing && $row['Dealer_ID']==$d['Dealer_ID']?'selected':'' ?>>
<?= htmlspecialchars($d['Name']) ?>
</option>
<?php endwhile; ?>
</select>

<input type="date" name="date" required value="<?= $editing?$row['Date_of_Sale']:'' ?>">
<input type="number" step="0.01" name="price" placeholder="Sale Price" required value="<?= $editing?$row['Sale_Price']:'' ?>">
<select name="payment" required>
<?php foreach(['Cash','Loan','Credit'] as $pay): ?>
<option value="<?= $pay ?>" <?= $editing && $row['Payment_Method']==$pay?'selected':'' ?>><?= $pay ?></option>
<?php endforeach; ?>
</select>

<button type="submit" name="<?= $editing?'save':'add' ?>" style="background:#28a745;color:white;border:none;padding:10px;border-radius:6px;"><?= $editing?'Save Changes':'Add Transaction' ?></button>
</form>

<div class="table-wrap"><table>
<tr><th>ID</th><th>Car</th><th>Customer</th><th>Dealer</th><th>Date</th><th>Price</th><th>Payment</th><th>Actions</th></tr>
<?php while($r=$result->fetch_assoc()): ?>
<tr>
<td><?= $r['Transaction_ID'] ?></td>
<td><?= htmlspecialchars("{$r['Make']} {$r['Model']}") ?></td>
<td><?= htmlspecialchars($r['Customer']) ?></td>
<td><?= htmlspecialchars($r['Dealer']) ?></td>
<td><?= htmlspecialchars($r['Date_of_Sale']) ?></td>
<td>$<?= number_format($r['Sale_Price'],2) ?></td>
<td><?= htmlspecialchars($r['Payment_Method']) ?></td>
<td>
<a href="?edit=<?= $r['Transaction_ID'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $r['Transaction_ID'] ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
<a href="receipt.php?id=<?= $r['Transaction_ID'] ?>" class="receipt-btn" target="_blank">PDF</a>
</td>
</tr>
<?php endwhile; ?>
</table></div>

<?php include 'footer.php'; ?>
