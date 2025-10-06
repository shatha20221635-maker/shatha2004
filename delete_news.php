
<?php
require_once 'config.php';
session_start();

// 1️⃣ التحقق من وجود id
if (!isset($_GET['id']) || trim($_GET['id']) === '') {
    //die("❌ لم يتم تمرير رقم الخبر.");
}

$id = intval($_GET['id']); // نحوله إلى رقم صحيح

// 2️⃣ تنفيذ الحذف المنطقي (is_deleted = 1)
$stmt = $conn->prepare("UPDATE news SET is_deleted = 1 WHERE id = ?");
if (!$stmt) {
    //die("❌ خطأ في تحضير الاستعلام: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // ✅ نجاح الحذف → الرجوع إلى صفحة قائمة الأخبار
    header("Location: news_list.php?deleted=1");
    exit;
} else {
   // die("❌ فشل تنفيذ الحذف: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>