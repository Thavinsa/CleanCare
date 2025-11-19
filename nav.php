<?php
// nav.php
?>
<header class="topbar">
  <style>
    .topbar {
        background: #111827;
        padding: 15px 0;
        box-shadow: 0 0 15px rgba(14,165,233,0.4);
    }

    .topbar .wrap {
        width: 90%;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .brand {
        color: #0ea5e9;
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    nav {
        display: flex;
        gap: 15px;
    }

    nav a {
        padding: 10px 18px;
        background: #1e293b;
        border-radius: 8px;
        color: #e2e8f0;
        text-decoration: none;
        font-size: 15px;
        box-shadow: 0 0 10px rgba(14,165,233,0.4);
        transition: 0.25s;
    }

    nav a:hover {
        background: #0ea5e9;
        color: white;
        box-shadow: 0 0 18px #0ea5e9;
        transform: translateY(-3px);
    }
  </style>

  <div class="wrap">
    <div class="brand">CleanCare</div>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="customers.php">Customers</a>
      <a href="add_order.php">Add Order</a>
      <a href="view_orders.php">Orders</a>
      <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
    </nav>
  </div>
</header>
9