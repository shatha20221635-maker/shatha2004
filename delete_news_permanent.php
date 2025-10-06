<?php
// delete_news_permanent.php
require_once 'config.php';
session_start();

// 1) تحقق من رقم الخبر
if (!isset($_GET['id']) || trim($_GET['id']) === '') {
    die("❌ لم يتم تمرير رقم الخبر.");
}

$id = intval($_GET['id']);

// 2) تجهيز الاستعلام لحذف السجل نهائيًا
$sql = "DELETE FROM news WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    //die("❌ خطأ في التحضير: " . $conn->error);
}

$stmt->bind_param("i", $id);

// 3) تنفيذ الحذف
if ($stmt->execute()) {
    // ✅ تم الحذف بنجاح
    header("Location: deleted_news.php?permanent_deleted=1");
    exit;
} else {
   // die("❌ فشل الحذف النهائي: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
