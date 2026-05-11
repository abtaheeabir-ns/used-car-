<?php
$pageTitle = 'Admin Dashboard';
include 'header.php';

$conn = new mysqli('localhost', 'root', '', 'used_car_system');
if ($conn->connect_error) die("Database connection failed");

$sql = "
  SELECT pr.Request_ID, pr.Customer_ID, pr.Car_ID, pr.Request_Date, pr.Status,
         c.Make, c.Model, c.Year, c.Image,
         cu.Name AS CustomerName
  FROM purchase_requests pr
  JOIN Car c ON pr.Car_ID = c.Car_ID
  JOIN Customer cu ON pr.Customer_ID = cu.Customer_ID
  ORDER BY pr.Request_Date DESC
";

$result = $conn->query($sql);

$total    = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests")->fetch_assoc()['cnt'];
$pending  = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Pending'")->fetch_assoc()['cnt'];
$approved = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Approved'")->fetch_assoc()['cnt'];
$rejected = $conn->query("SELECT COUNT(*) AS cnt FROM purchase_requests WHERE Status='Rejected'")->fetch_assoc()['cnt'];
?>

<div class="page-panel"><h1 style="color:#0f172a;text-shadow:none;">Admin Dashboard - Purchase Requests</h1><p class="muted" style="margin-top:-4px;">Monitor all customer buy requests from one place.</p></div>

<div class="stat-grid">
  <div class="stat-box" style="background:linear-gradient(135deg,#2563eb,#38bdf8);">
    <strong><?= $total ?></strong><span>Total Requests</span>
  </div>
  <div class="stat-box" style="background:linear-gradient(135deg,#f59e0b,#facc15);color:#111827;">
    <strong><?= $pending ?></strong><span>Pending</span>
  </div>
  <div class="stat-box" style="background:linear-gradient(135deg,#16a34a,#4ade80);">
    <strong><?= $approved ?></strong><span>Approved</span>
  </div>
  <div class="stat-box" style="background:linear-gradient(135deg,#dc2626,#f87171);">
    <strong><?= $rejected ?></strong><span>Rejected</span>
  </div>
</div>

<div class="table-wrap"><table>
  <thead>
    <tr>
      <th>Request ID</th>
      <th>Customer</th>
      <th>Car Image</th>
      <th>Car</th>
      <th>Year</th>
      <th>Request Date</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['Request_ID']) ?></td>
      <td><?= htmlspecialchars($row['CustomerName']) ?></td>
      <td>
        <img src="<?= !empty($row['Image']) ? 'uploads/'.htmlspecialchars($row['Image']) : 'images/no-car.png' ?>" width="120" height="80" style="object-fit:cover;border-radius:8px;">
      </td>
      <td><?= htmlspecialchars($row['Make'] . ' ' . $row['Model']) ?></td>
      <td><?= htmlspecialchars($row['Year']) ?></td>
      <td><?= htmlspecialchars($row['Request_Date']) ?></td>
      <td><?= htmlspecialchars($row['Status']) ?></td>
      <td>
        <?php if($row['Status'] == 'Pending'): ?>
          <a href="approve_request.php?id=<?= $row['Request_ID'] ?>" class="approve-btn" onclick="return confirm('Approve this request?')">Approve</a>
          <a href="reject_request.php?id=<?= $row['Request_ID'] ?>" class="delete-btn" onclick="return confirm('Reject this request?')">Reject</a>
        <?php else: ?>
          No actions
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table></div>

<?php
$conn->close();
include 'footer.php';
?>
