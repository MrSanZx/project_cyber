<?php
// save.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        // เก็บข้อมูลชั่วคราวใน session เพื่อใช้ในหน้ายืนยันรหัส
        $_SESSION['temp_username'] = $username;
        $_SESSION['temp_password'] = $password;
        
        // Redirect ไปหน้ายืนยันรหัส 6 ตัว
        header("Location: verify_code.php");
        exit;
    }
}

// ถ้าไม่มีข้อมูล redirect กลับไปหน้า login
header("Location: login.php");
exit;
?>
