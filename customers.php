<?php
require 'db.php';
require 'auth.php';
require_login();

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer'])){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if($name !== ''){
        $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $name, $phone, $address);
        $stmt->execute();
        $msg = 'Customer added.';
    } else {
        $msg = 'Name is required.';
    }
}
$customers = $conn->query("SELECT * FROM customers ORDER BY name");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customers - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Customers</h1>
  <?php if($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<center>
  <div class="card">
    <h3>Add Customer</h3>
    <form method="post" class="form-inline">
      <input name="name" placeholder="Full name" required>
      <input name="phone" placeholder="Phone">
      <input name="address" placeholder="Address">
      <button name="add_customer" type="submit">Add</button>
    </form>
  </div>
  </center>
  <h3>All Customers</h3>
  <table>
    <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Address</th></tr></thead>
    <tbody>
    <?php while($c = $customers->fetch_assoc()): ?>
      <tr>
        <td><?= $c['customer_id'] ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td><?= htmlspecialchars($c['address']) ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
