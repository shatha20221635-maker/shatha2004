<?php
require_once 'config.php';
session_start();

// جلب جميع الأخبار مع اسم الفئة
$sql = "SELECT n.id, n.title, n.details, n.category_id, c.`category-name` AS category
        FROM news n
        LEFT JOIN categories c ON n.category_id = c.id
        WHERE n.is_deleted = 0
        ORDER BY n.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>قائمة الأخبار</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Cairo',sans-serif;
    background:linear-gradient(135deg,#0b2545 0%,#134e5e 100%);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.glass-box{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
    max-width:950px;
    width:100%;
    padding:40px 30px;
    color:#fff;
}

.glass-box h2{
    margin-bottom:25px;
    font-weight:700;
    text-align:center;
}

.table thead th{
    color:#ffd60a;
}
.table tbody td{
    color:#fff;
}
.btn-gradient{
    background:linear-gradient(45deg,#20c997,#0dcaf0);
    border:none; color:#fff; font-weight:bold;
    border-radius:25px; padding:6px 15px;
    transition:0.3s;
}
.btn-gradient:hover{opacity:0.9;transform:translateY(-2px);}
</style>
</head>
<body>

<div class="glass-box">
    <h2>📰 قائمة الأخبار</h2>

    <table class="table table-dark table-hover text-center align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>العنوان</th>
                <th>التفاصيل</th>
                <th>الفئة</th>
                <th>خيارات</th>
            </tr>
        </thead>
        <tbody>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td class="text-end"><?= htmlspecialchars($row['title']) ?></td>
                <td class="text-end"><?= htmlspecialchars($row['details']) ?></td>
                <td><?= htmlspecialchars($row['category'] ?? 'غير محدد') ?></td>
                <td>
                   
                    <a href="delete_news.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">حذف</a>

                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">لا توجد أخبار حالياً.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="add_news.php" class="btn btn-gradient">➕ إضافة خبر جديد</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

