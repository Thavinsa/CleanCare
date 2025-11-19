<?php
require 'db.php';
require 'auth.php';
require_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT o.*, c.name, c.phone, c.address FROM orders o JOIN customers c ON o.customer_id=c.customer_id WHERE o.order_id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if(!$order){
    echo "Order not found"; exit;
}
$items = $conn->query("SELECT * FROM order_items WHERE order_id=$id");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order #<?= $order['order_id'] ?> - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Order #<?= $order['order_id'] ?></h1>
  <p><strong>Customer:</strong> <?= htmlspecialchars($order['name']) ?> (<?= htmlspecialchars($order['phone']) ?>)</p>
  <p><strong>Date:</strong> <?= $order['order_date'] ?></p>
  <p><strong>Status:</strong> <?= $order['status'] ?> &nbsp; <a href="update_status.php?id=<?= $order['order_id'] ?>">Update status</a></p>
  <h3>Items</h3>
  <table>
    <thead><tr><th>Type</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php while($it = $items->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($it['cloth_type']) ?></td>
        <td><?= $it['quantity'] ?></td>
        <td>Rs <?= number_format($it['price_per_item'],2) ?></td>
        <td>Rs <?= number_format($it['subtotal'],2) ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <h3>Total: Rs <?= number_format($order['total_amount'],2) ?></h3>
  <p><a href="receipt.php?id=<?= $order['order_id'] ?>" target="_blank">Print Receipt</a></p>
</div>
</body>
</html>
