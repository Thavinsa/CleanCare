<?php
require 'db.php';
require 'auth.php';
require_login();

$customers = $conn->query("SELECT * FROM customers ORDER BY name");
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_order'])){
    $customer_id = intval($_POST['customer_id']);
    $types = $_POST['cloth_type'];
    $qtys = $_POST['quantity'];
    $prices = $_POST['price'];

    // calculate totals
    $total = 0;
    for($i=0;$i<count($types);$i++){
        $q = (int)$qtys[$i]; $p = (float)$prices[$i];
        $total += $q * $p;
    }

    // insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, status) VALUES (?, ?, 'Received')");
    $stmt->bind_param('id', $customer_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // insert items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, cloth_type, quantity, price_per_item, subtotal) VALUES (?, ?, ?, ?, ?)");
    for($i=0;$i<count($types);$i++){
        $type = trim($types[$i]);
        if($type === '') continue;
        $q = (int)$qtys[$i]; $p = (float)$prices[$i];
        $sub = $q * $p;
        $stmt_item->bind_param('isidd', $order_id, $type, $q, $p, $sub);
        $stmt_item->execute();
    }
    $msg = "Order created. ID: $order_id";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Order - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
  <script>
    function addRow(){
      const container = document.getElementById('items');
      const row = document.createElement('div'); row.className='item-row';
      row.innerHTML = `<input name="cloth_type[]" placeholder="Cloth type" required>
                       <input name="quantity[]" type="number" min="1" value="1" required>
                       <input name="price[]" type="number" step="0.01" min="0" value="0" required>
                       <button type="button" onclick="this.parentElement.remove()">Remove</button>`;
      container.appendChild(row);
    }
  </script>
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1>Add Order</h1>
  <?php if($msg): ?><div class="success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <form method="post">
    <label>Customer</label>
    <select name="customer_id" required>
      <?php while($c = $customers->fetch_assoc()): ?>
        <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['name'])." (".$c['phone'].")" ?></option>
      <?php endwhile; ?>
    </select>

    <h3>Items</h3>
    <div id="items">
      <div class="item-row">
        <input name="cloth_type[]" placeholder="Cloth type (e.g., Shirt)" required>
        <input name="quantity[]" type="number" min="1" value="1" required>
        <input name="price[]" type="number" step="0.01" min="0" value="0" required>
      </div>
    </div>
    <p><button type="button" onclick="addRow()">Add item</button></p>
    <button name="create_order" type="submit">Create Order</button>
  </form>
</div>
</body>
</html>
