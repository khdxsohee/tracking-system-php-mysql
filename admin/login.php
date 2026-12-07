<?php
require_once __DIR__ . '/../config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($p, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Galat username ya password.';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<style>
  body { font-family: system-ui; background:#f3f4f6; display:flex;
         align-items:center; justify-content:center; height:100vh; margin:0;}
  form { background:#fff; padding:32px; border-radius:12px; width:320px;
         box-shadow:0 4px 16px rgba(0,0,0,.1);}
  h2 { margin-top:0; }
  input { width:100%; padding:10px; margin-bottom:12px;
          border:1px solid #ccc; border-radius:6px;}
  button { width:100%; padding:10px; background:#2563eb; color:#fff;
           border:0; border-radius:6px; cursor:pointer;}
  .err { background:#fee2e2; color:#b91c1c; padding:8px;
         border-radius:6px; margin-bottom:12px; font-size:14px;}
</style>
</head>
<body>
<form method="post">
  <h2>🔐 Admin Login</h2>
  <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <input name="username" placeholder="Username" required>
  <input name="password" type="password" placeholder="Password" required>
  <button>Login</button>
</form>
</body>
</html>