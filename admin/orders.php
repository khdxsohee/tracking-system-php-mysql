<?php require 'auth.php';

// Status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int)$_POST['id']]);
    header('Location: orders.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM orders
        WHERE tracking_number LIKE ? OR customer_name LIKE ? OR phone LIKE ?
        ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
}
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$statuses = ['Pending','Processing','Shipped','Out for Delivery','Delivered','Cancelled'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>All Orders</title>
<style>
  body { font-family:system-ui; background:#f3f4f6; padding:24px; margin:0;}
  .wrap { max-width:1100px; margin:auto; }
  .nav a { margin-right:16px; color:#2563eb; text-decoration:none;}
  .nav { margin-bottom:16px; }
  table { width:100%; background:#fff; border-collapse:collapse;
          border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.08);}
  th, td { padding:10px; text-align:left; font-size:13px; border-bottom:1px solid #eee;}
  th { background:#e5e7eb; }
  tr:hover { background:#f9fafb; }
  input[type=text] { padding:10px; width:300px; border:1px solid #ccc;
                     border-radius:6px; margin-bottom:16px;}
  select { padding:4px; border-radius:4px; border:1px solid #ccc; font-size:12px;}
  .del { color:#dc2626; text-decoration:none; font-size:12px;}
  .btn { background:#16a34a; color:#fff; padding:8px 14px; border-radius:6px;
         text-decoration:none; font-size:14px;}
</style>
</head>
<body>
<div class="wrap">
  <div class="nav">
    <a href="index.php">➕ Add Order</a>
    <a href="orders.php"><b>📋 All Orders</b></a>
    <a href="logout.php" style="color:#dc2626">Logout</a>
  </div>

  <form method="get" style="display:flex;gap:10px;align-items:center;">
    <input type="text" name="q" placeholder="Search tracking / name / phone"
           value="<?= htmlspecialchars($search) ?>">
    <button style="padding:10px 16px;border:0;background:#2563eb;color:#fff;
                   border-radius:6px;cursor:pointer;">Search</button>
  </form>

  <p><b>Total Orders:</b> <?= count($orders) ?></p>

  <table>
    <tr>
      <th>Tracking</th><th>Customer</th><th>Product</th>
      <th>Price</th><th>Status</th><th>Date</th><th>Actions</th>
    </tr>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td><b><?= htmlspecialchars($o['tracking_number']) ?></b></td>
      <td>
        <?= htmlspecialchars($o['customer_name']) ?><br>
        <small><?= htmlspecialchars($o['phone'] ?? '') ?></small>
      </td>
      <td><?= htmlspecialchars($o['product_name']) ?> (x<?= $o['quantity'] ?>)</td>
      <td>Rs <?= number_format($o['price'], 0) ?></td>
      <td>
        <form method="post" style="margin:0">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <input type="hidden" name="update_status" value="1">
          <select name="status" onchange="this.form.submit()">
            <?php foreach ($statuses as $s): ?>
              <option <?= $s === $o['status'] ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </td>
      <td><small><?= date('d M Y', strtotime($o['created_at'])) ?></small></td>
      <td>
        <a href="edit.php?id=<?= $o['id'] ?>" style="font-size:12px">Edit</a> |
        <a href="delete.php?id=<?= $o['id'] ?>" class="del"
           onclick="return confirm('Delete this order?')">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>