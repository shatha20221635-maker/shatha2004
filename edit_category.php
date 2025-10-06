<?php
require_once 'config.php';
session_start();


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die(" لم يتم تمرير رقم الفئة.");
}
$id = intval($_GET['id']);
$msg = "";


$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
if (!$stmt) {
   // die("خطأ في الاستعلام: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();
$stmt->close();

if (!$category) {
    //die(" الفئة غير موجودة.");
}



if (array_key_exists('name', $category)) {
    $dbKey = 'name';
    $sqlCol = 'name';
} elseif (array_key_exists('category-name', $category)) {
    $dbKey = 'category-name';
  
    $sqlCol = '`category-name`';
} else {
   // die("لا يوجد عمود اسم الفئة متوقع في جدول categories.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $name = trim($_POST['name'] ?? $_POST['category-name'] ?? '');

    if ($name === '') {
        $msg = " الرجاء إدخال اسم الفئة";
    } else {
        // نجهّز جملة التحديث مع اسم العمود الصحيح
        $sql = "UPDATE categories SET {$sqlCol} = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
           // die(" خطأ في الاستعلام: " . $conn->error);
        }
        $stmt->bind_param("si", $name, $id);
        if ($stmt->execute()) {
          
            header("Location: categories_list.php?updated=1");
            exit;
        } else {
            $msg = " فشل التعديل: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>✏️ تعديل الفئة</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Cairo',sans-serif;
    background:linear-gradient(135deg,#0b2545 0%,#134e5e 100%);
    min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;
}
.glass-box{
    background:rgba(255,255,255,0.12); backdrop-filter:blur(15px);
    border-radius:25px; padding:30px; width:420px; color:#fff; box-shadow:0 8px 25px rgba(0,0,0,0.25);
}
</style>
</head>
<body>

<div class="glass-box">
    <h2>✏️ تعديل الفئة</h2>

    <?php if(!empty($msg)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3 text-end">
            <label for="name" class="form-label">اسم الفئة</label>
            
            <input type="text" name="name" id="name" class="form-control"
                   value="<?= htmlspecialchars($category[$dbKey] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">💾 حفظ التعديلات</button>
        <a href="categories_list.php" class="btn btn-secondary">⬅️ رجوع</a>
    </form>
</div>

</body>
</html>

