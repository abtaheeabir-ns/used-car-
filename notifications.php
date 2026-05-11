<?php
$pageTitle = 'My Notifications';
include 'header.php';

if($role != 'customer') {
    echo "<p style='color:red;'>Access denied.</p>";
    include 'footer.php';
    exit;
}

$conn = new mysqli('localhost','root','','used_car_system');
$customer_id = $_SESSION['customer_id'];

$conn->query("UPDATE notifications SET is_read=1 WHERE customer_id=$customer_id");
$result = $conn->query("SELECT * FROM notifications WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<div class="page-panel"><h2 style="color:#0f172a;text-shadow:none;">My Notifications</h2></div>

<?php if($result->num_rows == 0): ?>
    <p style="color:#888; text-align:center; margin-top:30px;">No notifications yet.</p>
<?php else: ?>
<div class="table-wrap"><table>
    <thead>
        <tr>
            <th>Message</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
    <?php while($n = $result->fetch_assoc()): ?>
    <tr>
        <td style="text-align:left;"><?= htmlspecialchars($n['message']) ?></td>
        <td><?= htmlspecialchars($n['created_at']) ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table></div>
<?php endif; ?>

<?php include 'footer.php'; ?>
