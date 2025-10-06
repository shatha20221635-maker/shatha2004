<?php
// بيانات الاتصال بقاعدة البيانات
$servername = "127.0.0.1";   // أو localhost
$username   = "root";        // المستخدم الافتراضي
$password   = "";            // غالباً بدون كلمة مرور في XAMPP
$dbname     = "news_db";     // ← اكتبي اسم القاعدة عندك بالضبط
$port       = 3306;          // المنفذ الافتراضي لـ MySQL

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// فحص الاتصال
if ($conn->connect_error) {
    die("❌ فشل الاتصال: " . $conn->connect_error);
} else {
   // echo "✅ الاتصال ناجح بقاعدة البيانات!";
}
?>

