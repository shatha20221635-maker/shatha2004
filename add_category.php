<?php
// اتصال بقاعدة البيانات
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO categories (`category-name`) VALUES (?)");
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            // ✅ نجاح الإضافة → إعادة توجيه
            header("Location: categories_list.php?added=1");
            exit;
        } else {
            $msg = "❌ حدث خطأ أثناء الإضافة";
        }
        $stmt->close();
    } else {
        $msg = "⚠️ الرجاء إدخال اسم الفئة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إضافة فئة</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- خط Cairo -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif;
    /* خلفية متدرجة ناعمة */
    background:linear-gradient(135deg,#0b2545 0%,#134e5e 100%);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

/* صندوق التأثير الزجاجي */
.glass-box{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
    max-width:420px;
    width:100%;
    padding:40px 30px;
    color:#fff;
    text-align:center;
}

.glass-box h2{
    margin-bottom:25px;
    font-weight:700;
    letter-spacing:1px;
}

.form-label{font-weight:600;color:#e0e0e0;}

.form-control{
    border-radius:30px;
    background:rgba(255,255,255,0.2);
    border:none;
    color:#fff;
}
.form-control::placeholder{color:#f0f0f0;opacity:0.8;}

.btn-gradient{
    background:linear-gradient(45deg,#20c997,#0dcaf0);
    border:none;
    color:#fff;
    font-weight:bold;
    border-radius:30px;
    padding:10px 40px;
    transition:all 0.3s ease;
}
.btn-gradient:hover{
    opacity:0.9;
    transform:translateY(-2px);
}

.alert{
    border-radius:20px;
    background:rgba(255,255,255,0.2);
    border:none;
    color:#fff;
    font-weight:600;
}
</style>
</head>
<body>

<div class="glass-box">
    <h2>➕ إضافة فئة جديدة</h2>

    <?php if(!empty($msg)): ?>
      <div class="alert text-center"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3 text-start">
       <label for="category" class="form-label text-end d-block fw-bold">اسم الفئة</label>
        <input type="text" name="name" class="form-control" placeholder="أدخل اسم الفئة" required>
        
      </div>
      <button type="submit" class="btn btn-gradient mt-2">إضافة</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

