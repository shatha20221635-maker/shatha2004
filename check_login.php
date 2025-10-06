<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // البحث عن المستخدم في قاعدة البيانات
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        

        if (password_verify($password, $user['password'])) {
            // تسجيل الدخول ناجح ✅
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<script>alert('❌ كلمة المرور غير صحيحة'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('❌ البريد الإلكتروني غير مسجل'); window.location='login.php';</script>";
    }

    $stmt->close();
}
?>

