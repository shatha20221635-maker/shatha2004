<?php
require_once 'config.php';
session_start();

// تأكد أن id واصل
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ لم يتم تمرير رقم الفئة.");
}

$id = intval($_GET['id']);

// نحذف الفئة نهائي
$stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
if (!$stmt) {
    die("❌ خطأ في الاستعلام: " . $conn->error);
}
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // ✅ حذف ناجح → رجوع لقائمة الفئات
    header("Location: categories_list.php?deleted=1");
    exit;
} else {
    echo "❌ فشل الحذف: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
