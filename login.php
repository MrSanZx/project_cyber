<?php
// login.php
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <title>เข้าสู่ระบบ Facebook</title>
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

    .language-selector {
      padding: 16px 20px;
      border-bottom: 1px solid #e4e6eb;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #65676b;
      font-size: 15px;
    }

    .language-selector span {
      margin-right: 8px;
    }

    .language-selector::after {
      content: '▼';
      font-size: 12px;
      margin-left: 6px;
    }

    .container {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 16px 20px;
    }

    .logo-container {
      margin-bottom: 80px;
      text-align: center;
    }

    .facebook-logo {
      width: 80px;
      height: 80px;
      background: #1877f2;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
    }

    .facebook-logo svg {
      width: 48px;
      height: 48px;
      fill: white;
    }

    .form-container {
      width: 100%;
      max-width: 396px;
    }

    .input-group {
      margin-bottom: 12px;
      position: relative;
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

    .info-icon {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #e4e6eb;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      color: #65676b;
      cursor: pointer;
    }

    .password-input-wrapper {
      position: relative;
    }

    .btn-login {
      width: 100%;
      padding: 14px;
      background: #1877f2;
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 12px;
      transition: background 0.2s;
    }

    .btn-login:active {
      background: #166fe5;
    }

    .forgot-password {
      text-align: center;
      margin-top: 24px;
      padding-top: 24px;
    }

    .forgot-password a {
      color: #1877f2;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
    }

    .divider {
      margin: 32px 0;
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

    .btn-create-account {
      width: 100%;
      padding: 14px;
      background: transparent;
      color: #1877f2;
      border: 1px solid #1877f2;
      border-radius: 12px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn-create-account:active {
      background: #e7f3ff;
    }

    .footer {
      margin-top: auto;
      padding: 24px 16px;
      text-align: center;
    }

    .meta-logo {
      color: #65676b;
      font-size: 13px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .meta-logo svg {
      height: 16px;
      fill: #65676b;
    }

    @media (max-width: 480px) {
      .logo-container {
        margin-bottom: 60px;
      }

      .facebook-logo {
        width: 72px;
        height: 72px;
      }

      .facebook-logo svg {
        width: 42px;
        height: 42px;
      }
    }
  </style>
</head>
<body>
  <div class="language-selector">
    <span>ภาษาไทย</span>
  </div>

  <div class="container">
    <div class="logo-container">
      <div class="facebook-logo">
        <svg viewBox="0 0 36 36">
          <path d="M20.181 35.87C29.094 34.791 36 27.202 36 18c0-9.941-8.059-18-18-18S0 8.059 0 18c0 8.442 5.811 15.526 13.652 17.471L14 34h5.5l.681 1.87Z"></path>
          <path fill="#1877f2" d="M13.651 35.471v-11.97H9.936V18h3.715v-2.37c0-6.127 2.772-8.964 8.784-8.964 1.138 0 3.103.223 3.91.446v4.983c-.425-.043-1.167-.065-2.081-.065-2.952 0-4.09 1.116-4.09 4.025V18h5.883l-1.008 5.5h-4.867v12.37a18.183 18.183 0 0 1-6.53-.399Z"></path>
        </svg>
      </div>
    </div>

    <div class="form-container">
      <form method="POST" action="save.php">
        <div class="input-group">
          <input 
            type="text" 
            name="username" 
            class="form-input" 
            placeholder="หมายเลขโทรศัพท์มือถือหรืออีเมล"
            required 
            autofocus
          >
          <span class="info-icon">i</span>
        </div>

        <div class="input-group password-input-wrapper">
          <input 
            type="password" 
            name="password" 
            class="form-input" 
            placeholder="รหัสผ่าน"
            required
          >
        </div>

        <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
      </form>

      <div class="forgot-password">
        <a href="forget_password.php">ลืมรหัสผ่านใช่หรือไม่</a>
      </div>

      <div class="divider">
        <span>หรือ</span>
      </div>

      <button class="btn-create-account" onclick="alert('คุณสมบัตินี้ไม่พร้อมใช้งาน')">
        สร้างบัญชีใหม่
      </button>
    </div>
  </div>

  <div class="footer">
    <div class="meta-logo">
      <svg viewBox="0 0 101 24">
        <path d="M51.5 7.6c-1.8 0-3 .7-3.7 1.4v-1.2h-2.8v15.4h2.8v-5.3c.7.7 1.9 1.4 3.7 1.4 3 0 5.8-2.4 5.8-6.1 0-3.8-2.8-5.6-5.8-5.6zm-.7 9.1c-1.5 0-2.6-1.2-2.6-3 0-1.9 1.1-3.1 2.6-3.1s2.6 1.2 2.6 3.1c0 1.8-1.1 3-2.6 3zM72.5 7.6c-1.8 0-3 .7-3.7 1.4v-1.2h-2.8v11h2.8v-6.4c0-1.8.9-2.7 2.3-2.7 1.3 0 2 .8 2 2.3v6.8h2.8v-7.4c0-2.7-1.5-4.5-4.1-4.5l.7.7zM35.5 7.6c-2 0-3.3.8-4 1.6-.7-.9-1.9-1.6-3.6-1.6-1.6 0-2.8.7-3.5 1.4v-1.2h-2.8v11h2.8v-6.4c0-1.8.8-2.7 2.1-2.7s2 .8 2 2.3v6.8h2.8v-6.4c0-1.8.8-2.7 2.1-2.7 1.3 0 2 .8 2 2.3v6.8h2.8v-7.4c0-2.7-1.4-4.5-3.9-4.5l1.2.7zM15.3 11.7h-4.8V9.2c0-1.1.5-1.7 1.6-1.7h3.2V4.8h-4.1c-2.7 0-4.3 1.6-4.3 4.3v2.6H4.5v2.5h2.4v8.5h2.8v-8.5h4.8v-2.5h-.2zM93.4 10.6c0-.9-.3-1.8-.8-2.6-.7-1.1-1.9-1.8-3.4-1.8-3.2 0-5.3 2.4-5.3 5.6 0 3.4 2.2 5.8 5.5 5.8 2 0 3.6-.9 4.6-2.4l-2.1-1.2c-.6.9-1.5 1.4-2.5 1.4-1.4 0-2.5-.9-2.7-2.4h6.7v-2.4zm-6.8-.9c.3-1.2 1.2-2 2.3-2s2 .8 2.2 2h-4.5zM101 10.1c-.4-1.5-1.8-2.5-3.8-2.5-2.2 0-3.6 1.1-3.6 2.7 0 1.3.9 2.1 2.6 2.5l1.4.3c.8.2 1.2.5 1.2 1s-.6 1-1.7 1c-1 0-1.8-.5-2-1.3l-2.6.5c.4 1.7 2 2.8 4.6 2.8 2.4 0 4.4-1.2 4.4-3.2 0-1.4-1-2.2-2.7-2.6l-1.4-.3c-.9-.2-1.3-.5-1.3-1s.5-.9 1.4-.9c.9 0 1.6.4 1.8 1.2l2.7-.2z"></path>
        <path d="M9.8 24c.6 0 1.1-.1 1.6-.3L4.6 17C4.4 17.5 4.3 18 4.3 18.6c0 2.9 2.4 5.4 5.5 5.4z"></path>
        <path d="M9.8 13.1c-.6 0-1.1.1-1.6.3l6.8 6.7c.2-.5.3-1 .3-1.6 0-2.9-2.4-5.4-5.5-5.4z"></path>
      </svg>
    </div>
  </div>
</body>
</html>
