<?php
require 'db.php';
require 'auth.php';

require_login();              
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if(!$order){ echo "Order not found"; exit; }

$statuses = ['Received','Washing','Ironing','Ready','Delivered'];

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $status = $_POST['status'];
    $paid = isset($_POST['paid']) ? 1 : 0;
    $stmt = $conn->prepare("UPDATE orders SET status=?, paid=? WHERE order_id=?");
    $stmt->bind_param('sii', $status, $paid, $id);
    $stmt->execute();
    $msg = 'Updated.';
    header("Location: view_order.php?id=$id");
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Update Status - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Update Order #<?= $order['order_id'] ?></h1>
  <form method="post">
    <label>Status</label>
    <select name="status">
      <?php foreach($statuses as $s): ?>
        <option value="<?= $s ?>" <?= $order['status']==$s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <label><input type="checkbox" name="paid" <?= $order['paid'] ? 'checked' : '' ?>> Mark as paid</label>
    <button type="submit">Save</button>
  </form>
</div>
</body>
</html>
