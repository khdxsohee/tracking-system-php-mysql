<?php require 'auth.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'tracking_number' => trim($_POST['tracking_number']),
        'customer_name'   => trim($_POST['customer_name']),
        'phone'           => trim($_POST['phone']),
        'email'           => trim($_POST['email']),
        'address'         => trim($_POST['address']),
        'product_name'    => trim($_POST['product_name']),
        'quantity'        => (int)$_POST['quantity'],
        'price'           => (float)$_POST['price'],
        'courier'         => trim($_POST['courier']),
        'status'          => $_POST['status'],
        'notes'           => trim($_POST['notes']),
    ];

    try {
        $sql = "INSERT INTO orders
                (tracking_number, customer_name, phone, email, address,
                 product_name, quantity, price, courier, status, notes)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $pdo->prepare($sql)->execute(array_values($data));
        $msg = '✅ Order add ho gaya: ' . htmlspecialchars($data['tracking_number']);
    } catch (PDOException $e) {
        $msg = '❌ Error: ' . ($e->errorInfo[1] == 1062
              ? 'Ye tracking number pehle se maujood hai.'
              : $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Order</title>
<style>
  body { font-family: system-ui; background:#f3f4f6; padding:24px; margin:0;}
  .wrap { max-width: 700px; margin:auto; background:#fff; padding:24px;
          border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.08);}
  h2 { margin-top:0; }
  input, textarea, select { width:100%; padding:10px; margin-bottom:10px;
          border:1px solid #ccc; border-radius:6px; font-family:inherit;}
  .row { display:flex; gap:10px; }
  .row > * { flex:1; }
  button { background:#16a34a; color:#fff; border:0; padding:12px;
           border-radius:8px; cursor:pointer; width:100%; font-weight:bold;}
  .msg { background:#dbeafe; padding:12px; border-radius:8px; margin-bottom:16px;}
  .nav a { margin-right:16px; color:#2563eb; text-decoration:none;}
  .nav { margin-bottom:20px; }
</style>
</head>
<body>
<div class="wrap">
  <div class="nav">
    <a href="index.php"><b>➕ Add Order</b></a>
    <a href="orders.php">📋 All Orders</a>
    <a href="logout.php" style="color:#dc2626">Logout (<?= htmlspecialchars($_SESSION['admin_user']) ?>)</a>
  </div>

  <h2>➕ Add New Order</h2>
  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

  <form method="post">
    <div class="row">
      <input name="tracking_number" id="tnum" placeholder="Tracking Number" required>
      <button type="button" onclick="gen()" style="background:#475569;max-width:140px;">
        Auto Generate
      </button>
    </div>

    <input name="customer_name" placeholder="Customer Name" required>
    <div class="row">
      <input name="phone" placeholder="Phone" required>
      <input name="email" type="email" placeholder="Email">
    </div>

    <textarea name="address" placeholder="Address" required></textarea>

    <input name="product_name" placeholder="Product Name" required>
    <div class="row">
      <input name="quantity" type="number" min="1" value="1" placeholder="Qty">
      <input name="price" type="number" step="0.01" placeholder="Price">
      <input name="courier" placeholder="Courier">
    </div>

    <select name="status">
      <option>Pending</option>
      <option>Processing</option>
      <option>Shipped</option>
      <option>Out for Delivery</option>
      <option>Delivered</option>
      <option>Cancelled</option>
    </select>

    <textarea name="notes" placeholder="Notes (optional)"></textarea>

    <button>Add Order</button>
  </form>
</div>

<script>
function gen() {
  document.getElementById('tnum').value =
    'TRK' + Math.floor(100000 + Math.random() * 900000);
}
</script>
</body>
</html>