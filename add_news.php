<?php
require_once 'config.php';
session_start();

$msg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $details = trim($_POST['details']);
    $category_id = intval($_POST['category_id']);
    $user_id = 5; 
    $status = 'active';
    $is_deleted = 0;

    if ($title != "" && $details != "" && $category_id > 0) {
        $stmt = $conn->prepare("INSERT INTO news (title, details, category_id, user_id, status, is_deleted) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
           // die("❌ خطأ في تحضير الاستعلام: " . $conn->error);
        }

        $stmt->bind_param("ssissi", $title, $details, $category_id, $user_id, $status, $is_deleted);

        if ($stmt->execute()) {
            $msg = "✅ تم إضافة الخبر بنجاح!";
        } else {
            $msg = "❌ خطأ أثناء الإضافة: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $msg = "⚠️ الرجاء تعبئة جميع الحقول بشكل صحيح.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إضافة خبر جديد</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Tajawal', sans-serif;
    background: linear-gradient(135deg, #001f3f, #20c997);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.card-glass {
    background: rgba(255,255,255,0.9);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    max-width: 550px;
    width: 100%;
}
h2 {
    text-align: center;
    color: #001f3f;
    font-weight: bold;
    margin-bottom: 20px;
}
.btn-primary {
    background: #001f3f;
    border: none;
    border-radius: 30px;
}
.btn-primary:hover {
    background: #20c997;
    color: #001f3f;
}
.alert {
    text-align: center;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="card-glass">
    <h2>📰 إضافة خبر جديد</h2>

    <?php if ($msg != ""): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">عنوان الخبر</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">تفاصيل الخبر</label>
            <textarea name="details" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">الفئة</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- اختر الفئة --</option>
                <?php
                $result = $conn->query("SELECT id, `category-name` FROM categories");
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['category-name']) . '</option>';
                    }
                } else {
                    echo '<option disabled>لا توجد فئات مضافة بعد</option>';
                }
                ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">إضافة الخبر</button>
    </form>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-outline-secondary">🔙 العودة للوحة التحكم</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


