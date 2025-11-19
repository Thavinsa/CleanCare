<?php
require 'db.php';
require 'auth.php';
require_login();

$orders = $conn->query("SELECT o.*, c.name FROM orders o JOIN customers c ON o.customer_id=c.customer_id ORDER BY o.order_date DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Orders - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>All Orders</h1>
  <table>
    <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Paid</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($o = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= $o['order_id'] ?></td>
        <td><?= htmlspecialchars($o['name']) ?></td>
        <td><?= $o['order_date'] ?></td>
        <td>Rs <?= number_format($o['total_amount'],2) ?></td>
        <td><?= $o['status'] ?></td>
        <td><?= $o['paid'] ? 'Yes' : 'No' ?></td>
        <td>
          <a href="view_order.php?id=<?= $o['order_id'] ?>">View</a> |
          <a href="update_status.php?id=<?= $o['order_id'] ?>">Update</a> |
          <a href="receipt.php?id=<?= $o['order_id'] ?>" target="_blank">Receipt</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
