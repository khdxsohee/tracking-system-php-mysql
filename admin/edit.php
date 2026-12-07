<?php require 'auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$o = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$o) { die('Order not found'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['tracking_number','customer_name','phone','email','address',
               'product_name','quantity','price','courier','status','notes'];
    $vals = [];
    foreach ($fields as $f) $vals[] = $_POST[$f] ?? '';
    $vals[] = $id;

    $sql = "UPDATE orders SET " .
           implode(',', array_map(fn($f) => "$f=?", $fields)) .
           " WHERE id=?";
    $pdo->prepare($sql)->execute($vals);
    header('Location: orders.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Edit Order</title>
<style>
  body{font-family:system-ui;background:#f3f4f6;padding:24px;margin:0}
  .wrap{max-width:700px;margin:auto;background:#fff;padding:24px;
        border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
  input,textarea,select{width:100%;padding:10px;margin-bottom:10px;
        border:1px solid #ccc;border-radius:6px}
  button{background:#16a34a;color:#fff;border:0;padding:12px;border-radius:8px;
         width:100%;font-weight:bold;cursor:pointer}
  .nav a{margin-right:16px;color:#2563eb;text-decoration:none}
</style></head>
<body>
<div class="wrap">
  <div class="nav"><a href="orders.php">← Back to Orders</a></div>
  <h2>Edit Order #<?= $o['id'] ?></h2>
  <form method="post">
    <input name="tracking_number" value="<?= htmlspecialchars($o['tracking_number']) ?>" required>
    <input name="customer_name" value="<?= htmlspecialchars($o['customer_name']) ?>" required>
    <input name="phone" value="<?= htmlspecialchars($o['phone']) ?>">
    <input name="email" value="<?= htmlspecialchars($o['email']) ?>">
    <textarea name="address"><?= htmlspecialchars($o['address']) ?></textarea>
    <input name="product_name" value="<?= htmlspecialchars($o['product_name']) ?>">
    <input name="quantity" type="number" value="<?= $o['quantity'] ?>">
    <input name="price" type="number" step="0.01" value="<?= $o['price'] ?>">
    <input name="courier" value="<?= htmlspecialchars($o['courier']) ?>">
    <select name="status">
      <?php foreach (['Pending','Processing','Shipped','Out for Delivery','Delivered','Cancelled'] as $s): ?>
        <option <?= $s === $o['status'] ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <textarea name="notes"><?= htmlspecialchars($o['notes']) ?></textarea>
    <button>Save Changes</button>
  </form>
</div>
</body>
</html>