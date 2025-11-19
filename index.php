<?php
require 'db.php';
require 'auth.php';
require_login();

$today = date('Y-m-d');

$stmt = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders WHERE DATE(order_date)=?");
$stmt->bind_param('s', $today);
$stmt->execute(); $res = $stmt->get_result(); $total_orders = $res->fetch_assoc()['total_orders'];

$stmt = $conn->prepare("SELECT COUNT(*) as pending FROM orders WHERE status!='Ready' AND status!='Delivered'");
$stmt->execute(); $res = $stmt->get_result(); $pending = $res->fetch_assoc()['pending'];

$stmt = $conn->prepare("SELECT COUNT(*) as ready FROM orders WHERE status='Ready'");
$stmt->execute(); $res = $stmt->get_result(); $ready = $res->fetch_assoc()['ready'];

$stmt = $conn->prepare("SELECT IFNULL(SUM(total_amount),0) as income FROM orders WHERE DATE(order_date)=?");
$stmt->bind_param('s', $today);
$stmt->execute(); $res = $stmt->get_result(); $income = $res->fetch_assoc()['income'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - CleanCare</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Center cards in dashboard */
    .cards {
        display: flex;
        justify-content: center; /* center horizontally */
        flex-wrap: wrap;         /* wrap on smaller screens */
        gap: 20px;
        margin: 30px 0;
    }

    .card.small {
        width: 200px;
        text-align: center;
        background: #1e293b; /* dark background for dark theme */
        color: #ffffff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(14,165,233,0.5); /* neon blue shadow */
        transition: transform 0.2s;
    }

    .card.small:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 20px rgba(14,165,233,0.8);
    }

    .card.small h3 {
        margin-bottom: 15px;
        color: #0ea5e9; /* neon blue title */
    }

    .card.small .big {
        font-size: 2em;
        font-weight: bold;
    }
  </style>
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container">
  <h1 style="text-align:center; color:#0ea5e9;">Dashboard</h1>
  
  <div class="cards">
    <div class="card small">
      <h3>Orders Today</h3>
      <p class="small"><?= $total_orders ?></p>
    </div>
    <div class="card small">
      <h3>Pending</h3>
      <p class="small"><?= $pending ?></p>
    </div>
    <div class="card small">
      <h3>Ready</h3>
      <p class="small"><?= $ready ?></p>
    </div>
    <div class="card small">
      <h3>Income Today</h3>
      <p class="small">Rs <?= number_format($income,2) ?></p>
    </div>
  </div>

  <h2>Recent Orders</h2>
  <table>
    <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php
    $q = $conn->query("SELECT o.order_id, o.order_date, o.total_amount, o.status, c.name FROM orders o JOIN customers c ON o.customer_id=c.customer_id ORDER BY o.order_date DESC LIMIT 10");
    while($row = $q->fetch_assoc()):
    ?>
      <tr>
        <td><?= $row['order_id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['order_date'] ?></td>
        <td>Rs <?= number_format($row['total_amount'],2) ?></td>
        <td><?= $row['status'] ?></td>
        <td>
          <a href="view_order.php?id=<?= $row['order_id'] ?>">View</a> |
          <a href="receipt.php?id=<?= $row['order_id'] ?>" target="_blank">Receipt</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
