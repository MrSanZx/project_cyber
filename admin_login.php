<?php
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // สมมติรหัส admin = adminpass
    if ($username === 'admin' && $password === 'adminpass') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <title>Admin Login</title>
  <style>
    body { font-family: Arial, sans-serif; background:#eee; padding:30px; }
    .box { max-width: 350px; margin:auto; background:white; padding:20px; border-radius:6px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);}
    input, button { width: 100%; padding:10px; margin: 10px 0; border-radius:5px; border:1px solid #ccc; }
    button { background:#333; color:#fff; border:none; cursor:pointer; }
    button:hover { background:#555; }
    .error { color: red; }
  </style>
</head>
<body>
  <div class="box">
    <h2>เข้าสู่ระบบผู้ดูแล</h2>
    <?php if($message): ?>
      <p class="error"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="ชื่อผู้ใช้" required autofocus />
      <input type="password" name="password" placeholder="รหัสผ่าน" required />
      <button type="submit">เข้าสู่ระบบ</button>
    </form>
  </div>
</body>
</html>

