<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ تأكدي من أسماء الأعمدة هنا (name, email, password) مثل اللي بقاعدة البيانات بالضبط
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
       // die("❌ خطأ في تحضير الاستعلام: " . $conn->error);
    }

    $stmt->bind_param("sss", $fullname, $email, $password);

    if ($stmt->execute()) {
       // echo "<script>alert('✅ تم إنشاء الحساب بنجاح!'); window.location='login.php';</script>";
    } else {
        echo "❌ خطأ أثناء حفظ البيانات: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تسجيل حساب جديد</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Tajawal',sans-serif;
    background: linear-gradient(135deg, #001f3f 0%, #20c997 100%);
    background-attachment: fixed;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}
.card-glass{
    background: rgba(255,255,255,0.85);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius:20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    padding:2.5rem;
    max-width:450px;
    width:100%;
    backdrop-filter: blur(15px);
}
.card-glass h2{
    color:#001f3f;
    text-align:center;
    font-weight:bold;
    margin-bottom:1.5rem;
}
.form-label{ color:#001f3f; font-weight:600; }
.form-control{
    background: rgba(255,255,255,0.95);
    border:1px solid #ccd6dd;
    border-radius:10px;
}
.form-control:focus{
    border-color:#20c997;
    box-shadow:0 0 0 .2rem rgba(32,201,151,.25);
}
.btn-primary{
    background:#001f3f;
    border:none;
    border-radius:30px;
    font-weight:bold;
    transition:0.3s;
}
.btn-primary:hover{
    background:#20c997;
    color:#001f3f;
}
.link{
    color:#20c997;
    text-decoration:none;
}
.link:hover{text-decoration:underline;}
.alert{
    border-radius:15px;
    padding:10px;
    font-weight:bold;
}
</style>
</head>

<body>
<div class="card-glass">
   <h2>إنشاء حساب جديد</h2>

   <?php if (!empty($msg)): ?>
     <div class="alert alert-info text-center"><?= $msg ?></div>
   <?php endif; ?>

   <form method="post">
      <div class="mb-3">
         <label class="form-label">الاسم الكامل</label>
         <input type="text" name="fullname" class="form-control" required>
      </div>
      <div class="mb-3">
         <label class="form-label">البريد الإلكتروني</label>
         <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
         <label class="form-label">كلمة المرور</label>
         <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">تسجيل</button>
   </form>
   <p class="mt-3 text-center">
       لديك حساب بالفعل؟
       <a href="login.php" class="link">تسجيل الدخول</a>
   </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




