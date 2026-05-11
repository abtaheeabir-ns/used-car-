<?php
$pageTitle='Manage Dealers';
include 'header.php';
if($role!='admin'){
    echo "<p style='color:red;'>Access denied. Only admin can view dealers.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$editing=false;
if(isset($_POST['save'])){
    $stmt=$conn->prepare("UPDATE Dealer SET Name=?, Contact_Number=?, Email=?, Address=? WHERE Dealer_ID=?");
    $stmt->bind_param("ssssi", $_POST['name'],$_POST['contact'],$_POST['email'],$_POST['address'],$_POST['id']);
    $stmt->execute();
}
if(isset($_POST['add'])){
    $stmt=$conn->prepare("INSERT INTO Dealer (Name, Contact_Number, Email, Address) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $_POST['name'],$_POST['contact'],$_POST['email'],$_POST['address']);
    $stmt->execute();
}
if(isset($_GET['edit'])){
    $editing=true;
    $id=intval($_GET['edit']);
    $row=$conn->query("SELECT * FROM Dealer WHERE Dealer_ID=$id")->fetch_assoc();
}
if(isset($_GET['delete'])){
    $id=intval($_GET['delete']);
    $stmt=$conn->prepare("DELETE FROM Dealer WHERE Dealer_ID=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

$result=$conn->query("SELECT * FROM Dealer");
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">Dealer Management</h2></div>

<h3><?= $editing?'Edit Dealer':'Add New Dealer' ?></h3>
<form method="post" class="card">
<?php if($editing): ?><input type="hidden" name="id" value="<?= $row['Dealer_ID'] ?>"><?php endif; ?>
<input type="text" name="name" placeholder="Dealer Name" required value="<?= $editing?htmlspecialchars($row['Name']):'' ?>">
<input type="text" name="contact" placeholder="Contact Number" required value="<?= $editing?htmlspecialchars($row['Contact_Number']):'' ?>">
<input type="email" name="email" placeholder="Email" required value="<?= $editing?htmlspecialchars($row['Email']):'' ?>">
<textarea name="address" placeholder="Address" required><?= $editing?htmlspecialchars($row['Address']):'' ?></textarea>
<button type="submit" name="<?= $editing?'save':'add' ?>" style="background:#28a745;color:white;border:none;padding:10px;border-radius:6px;"><?= $editing?'Save Changes':'Add Dealer' ?></button>
</form>

<div class="table-wrap"><table>
<tr><th>ID</th><th>Name</th><th>Contact</th><th>Email</th><th>Address</th><th>Actions</th></tr>
<?php while($r=$result->fetch_assoc()): ?>
<tr>
<td><?= $r['Dealer_ID'] ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= htmlspecialchars($r['Contact_Number']) ?></td>
<td><?= htmlspecialchars($r['Email']) ?></td>
<td><?= htmlspecialchars($r['Address']) ?></td>
<td>
<a href="?edit=<?= $r['Dealer_ID'] ?>" class="edit-btn">Edit</a>
<a href="?delete=<?= $r['Dealer_ID'] ?>" class="delete-btn" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table></div>

<?php include 'footer.php'; ?>
