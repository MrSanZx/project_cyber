<?php
// forget_password_process.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['email_or_phone'] ?? '');

    if ($input) {
        file_put_contents(__DIR__.'/data/forgot_password_requests.txt', date('Y-m-d H:i:s') . " - " . $input . PHP_EOL, FILE_APPEND);

        echo '<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ส่งคำขอเรียบร้อย - Facebook</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: #ffffff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 20px;
      color: #1c1e21;
    }
    .success-icon {
      width: 80px;
      height: 80px;
      background: #d4edda;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      margin-bottom: 24px;
    }
    h2 {
      font-size: 24px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 12px;
      color: #050505;
    }
    p {
      font-size: 15px;
      color: #65676b;
      text-align: center;
      line-height: 20px;
      margin-bottom: 24px;
    }
    a {
      color: white;
      background: #1877f2;
      padding: 12px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="success-icon">✓</div>
  <h2>ส่งคำขอเรียบร้อย</h2>
  <p>เราได้ส่งคำแนะนำไปยังอีเมลหรือหมายเลขโทรศัพท์ของคุณแล้ว<br>โปรดตรวจสอบอีเมลหรือข้อความของคุณเพื่อทำตามขั้นตอนถัดไป</p>
  <a href="login.php">กลับไปหน้าเข้าสู่ระบบ</a>
</body>
</html>';
        exit;
    }
}

header("Location: forget_password.php");
exit;
?>
