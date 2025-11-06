<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$log_file = __DIR__ . '/data/log.txt';
$logs = '';

if (file_exists($log_file)) {
    $logs = file_get_contents($log_file);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard - ข้อมูลที่เก็บได้</title>
<style>
  body { font-family: monospace, monospace; padding: 20px; background:#f0f2f5; }
  pre { background:#fff; padding:20px; border-radius:8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow-x:auto; max-height: 600px; }
  a.logout { color: #1877f2; font-weight: bold; text-decoration:none; }
</style>
</head>
<body>
  <h2>Admin Dashboard - ข้อมูลที่เก็บได้</h2>
  <p><a href="logout.php" class="logout">Logout</a></p>
  <?php if ($logs): ?>
    <pre><?php echo htmlspecialchars($logs); ?></pre>
  <?php else: ?>
    <p>ยังไม่มีข้อมูลที่ถูกเก็บไว้</p>
  <?php endif; ?>
</body>
</html>

