<?php
$pageTitle = 'Seller Requests';
include 'header.php';

if($role != 'admin'){
    echo "<p style='color:red;'>Access denied.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
if($conn->connect_error) die("DB Error");

$result = $conn->query("
    SELECT sr.*, c.Name
    FROM sell_requests sr
    JOIN Customer c ON sr.Customer_ID = c.Customer_ID
    ORDER BY sr.Sell_Request_ID DESC
");
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">Seller Requests</h2></div>

<div class="table-wrap"><table>
<tr>
    <th>ID</th>
    <th>Seller</th>
    <th>Image</th>
    <th>Car Details</th>
    <th>Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($r = $result->fetch_assoc()): ?>
<tr>
    <td><?= $r['Sell_Request_ID'] ?></td>
    <td><?= htmlspecialchars($r['Name']) ?></td>
    <td>
        <?php if(!empty($r['Image'])): ?>
            <img src="uploads/<?= htmlspecialchars($r['Image']) ?>" width="120" height="80" style="object-fit:cover;border-radius:8px;">
        <?php else: ?>
            No Image
        <?php endif; ?>
    </td>
    <td>
        <b><?= htmlspecialchars($r['Make'].' '.$r['Model'].' ('.$r['Year'].')') ?></b><br>
        Mileage: <?= htmlspecialchars($r['Mileage']) ?><br>
        Fuel: <?= htmlspecialchars($r['Fuel_Type']) ?><br>
        Transmission: <?= htmlspecialchars($r['Transmission']) ?><br>
        Condition: <?= htmlspecialchars($r['Car_Condition']) ?>
    </td>
    <td>$<?= number_format($r['Price'],2) ?></td>
    <td><?= htmlspecialchars($r['Status']) ?></td>
    <td>
        <?php if($r['Status'] == 'Pending'): ?>
            <a href="approve_sell_request.php?id=<?= $r['Sell_Request_ID'] ?>" class="approve-btn">Approve</a>
            <a href="reject_sell_request.php?id=<?= $r['Sell_Request_ID'] ?>" class="delete-btn">Reject</a>
        <?php else: ?>
            No action
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table></div>

<?php include 'footer.php'; ?>
