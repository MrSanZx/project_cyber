<?php
// forget_password.php
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <title>ค้นหาบัญชีของคุณ - Facebook</title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📘</text></svg>">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background: #ffffff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: #1c1e21;
    }

    .header {
      padding: 16px 20px;
      border-bottom: 1px solid #e4e6eb;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .back-button {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #f0f2f5;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: none;
      font-size: 20px;
      color: #050505;
      text-decoration: none;
    }

    .header-title {
      font-size: 17px;
      font-weight: 600;
      flex: 1;
      text-align: center;
      margin-right: 36px;
    }

    .container {
      flex: 1;
      display: flex;
      flex-direction: column;
      padding: 24px 16px;
      max-width: 500px;
      width: 100%;
      margin: 0 auto;
    }

    .icon-container {
      width: 80px;
      height: 80px;
      background: #e7f3ff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 24px;
    }

    .icon-container svg {
      width: 40px;
      height: 40px;
      fill: #1877f2;
    }

    .title {
      font-size: 24px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 12px;
      color: #050505;
    }

    .description {
      font-size: 15px;
      color: #65676b;
      text-align: center;
      line-height: 20px;
      margin-bottom: 32px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-input {
      width: 100%;
      padding: 14px 16px;
      border: 1px solid #dddfe2;
      border-radius: 12px;
      font-size: 16px;
      background: #f5f6f7;
      outline: none;
      transition: all 0.2s;
    }

    .form-input:focus {
      background: #ffffff;
      border-color: #1877f2;
    }

    .form-input::placeholder {
      color: #8a8d91;
    }

    .btn-search {
      width: 100%;
      padding: 14px;
      background: #1877f2;
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
      margin-bottom: 12px;
    }

    .btn-search:active {
      background: #166fe5;
    }

    .btn-cancel {
      width: 100%;
      padding: 14px;
      background: transparent;
      color: #1877f2;
      border: 1px solid #1877f2;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: block;
      text-align: center;
      transition: all 0.2s;
    }

    .btn-cancel:active {
      background: #e7f3ff;
    }

    .help-text {
      font-size: 13px;
      color: #65676b;
      margin-top: 16px;
      text-align: center;
      line-height: 18px;
    }

    .divider {
      margin: 24px 0;
      text-align: center;
      position: relative;
    }

    .divider::before {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      top: 50%;
      height: 1px;
      background: #e4e6eb;
    }

    .divider span {
      background: white;
      padding: 0 16px;
      position: relative;
      color: #65676b;
      font-size: 14px;
    }

    @media (max-width: 480px) {
      .container {
        padding: 20px 16px;
      }

      .title {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="header">
    <a href="login.php" class="back-button">←</a>
    <div class="header-title">ค้นหาบัญชีของคุณ</div>
  </div>

  <div class="container">
    <div class="icon-container">
      <svg viewBox="0 0 24 24">
        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
      </svg>
    </div>

    <h1 class="title">ค้นหาบัญชีของคุณ</h1>
    <p class="description">
      กรอกอีเมลหรือหมายเลขโทรศัพท์มือถือของคุณเพื่อค้นหาบัญชีของคุณ
    </p>

    <form method="POST" action="forget_password_process.php">
      <div class="form-group">
        <input 
          type="text" 
          name="email_or_phone" 
          class="form-input" 
          placeholder="อีเมลหรือหมายเลขโทรศัพท์มือถือ"
          required 
          autofocus
        >
      </div>

      <button type="submit" class="btn-search">ค้นหา</button>
      <a href="login.php" class="btn-cancel">ยกเลิก</a>
    </form>

    <div class="divider">
      <span>หรือ</span>
    </div>

    <p class="help-text">
      หากคุณไม่สามารถเข้าถึงอีเมลหรือหมายเลขโทรศัพท์มือถือของคุณได้<br>
      โปรดติดต่อศูนย์ช่วยเหลือ Facebook
    </p>
  </div>
</body>
</html>
