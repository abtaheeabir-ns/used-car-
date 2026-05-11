<?php
$pageTitle='Manage Customers';
include 'header.php';
if($role!='admin'){
    echo "<p style='color:red;'>Access denied. Only admin can view customers.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$editing=false;
if(isset($_POST['save'])){
    $stmt=$conn->prepare("UPDATE Customer SET Name=?, Email=?, Phone=?, Address=? WHERE Customer_ID=?");
    $stmt->bind_param("ssssi", $_POST['name'],$_POST['email'],$_POST['phone'],$_POST['address'],$_POST['id']);
    $stmt->execute();
}
if(isset($_POST['add'])){
    $stmt=$conn->prepare("INSERT INTO Customer (Name, Email, Phone, Address) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $_POST['name'],$_POST['email'],$_POST['phone'],$_POST['address']);
    $stmt->execute();
}
if(isset($_GET['edit'])){
    $editing=true;
    $id=intval($_GET['edit']);
    $row=$conn->query("SELECT * FROM Customer WHERE Customer_ID=$id")->fetch_assoc();
}
if(isset($_GET['delete'])){
    $id=intval($_GET['delete']);
    $stmt=$conn->prepare("DELETE FROM Customer WHERE Customer_ID=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

$result=$conn->query("SELECT * FROM Customer");
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">Customer Management</h2></div>

<h3><?= $editing?'Edit Customer':'Add New Customer' ?></h3>
<form method="post" class="card">
<?php if($editing): ?><input type="hidden" name="id" value="<?= $row['Customer_ID'] ?>"><?php endif; ?>
<input type="text" name="name" placeholder="Name" required value="<?= $editing?htmlspecialchars($row['Name']):'' ?>">
<input type="email" name="email" placeholder="Email" required value="<?= $editing?htmlspecialchars($row['Email']):'' ?>">
<input type="text" name="phone" placeholder="Phone" required value="<?= $editing?htmlspecialchars($row['Phone']):'' ?>">
<textarea name="address" placeholder="Address" required><?= $editing?htmlspecialchars($row['Address']):'' ?></textarea>
<button type="submit" name="<?= $editing?'save':'add' ?>" style="background:#28a745;color:white;border:none;padding:10px;border-radius:6px;"><?= $editing?'Save Changes':'Add Customer' ?></button>
</form>

<div class="table-wrap"><table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th></tr>
<?php while($r=$result->fetch_assoc()): ?>
<tr>
<td><?= $r['Customer_ID'] ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= htmlspecialchars($r['Email']) ?></td>
<td><?= htmlspecialchars($r['Phone']) ?></td>
<td><?= htmlspecialchars($r['Address']) ?></td>
<td>
<a href="?edit=<?= $r['Customer_ID'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $r['Customer_ID'] ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table></div>

<?php include 'footer.php'; ?>
