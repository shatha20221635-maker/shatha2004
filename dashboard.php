<?php
session_start();
// يمكنك إضافة شرط التحقق من تسجيل الدخول هنا
// if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>لوحة التحكم</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- خط Cairo -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif;
    background:linear-gradient(135deg,#0b2545 0%,#134e5e 100%);
    min-height:100vh;
    color:#fff;
}

/* --- Splash Logo --- */
#splash {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: linear-gradient(135deg,#0b2545 0%,#134e5e 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 2rem;
  font-weight: bold;
  z-index: 9999;
  transition: opacity 0.8s ease;
}
.logo-box {
  text-align: center;
  animation: fadein 1.2s;
}
@keyframes fadein {
  from {opacity: 0;}
  to   {opacity: 1;}
}

/* محتوى لوحة التحكم */
.dashboard-content{
    padding:60px 20px;
    text-align:center;
}
.dashboard-content h1{
    font-weight:700;
    margin-bottom:20px;
}
.card-glass{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
    padding:40px 30px;
    color:#fff;
    margin:20px auto;
    max-width:500px;
}
</style>
</head>
<body>

<!-- شعار البداية (Splash) -->
<div id="splash">
    <div class="logo-box">
        📰 أهلاً بك في نظام إدارة الأخبار
    </div>
</div>

<!-- محتوى لوحة التحكم -->
<div class="dashboard-content">
    <h2> مركز إدارة الأخبار</h2>
    <div class="card-glass">
       <a href="add_category.php" class="btn btn-light m-2">➕ إضافة فئة</a>
       <a href="add_news.php" class="btn btn-light m-2">📝 إضافة خبر</a>
       <a href="categories_list.php" class="btn btn-light m-2">📂 قائمةالفئات</a>
       <a href="news_list.php" class="btn btn-light m-2">📑 قائمةالأخبار</a>
       <a href="deleted_news.php" class="btn btn-light m-2">🗑 المحذوفات</a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// إخفاء الشعار بعد ثانيتين
window.addEventListener('load', () => {
    setTimeout(() => {
        const splash = document.getElementById('splash');
        splash.style.opacity = '0';
        setTimeout(() => splash.remove(), 800);
    }, 2000);
});
</script>

</body>
</html>


