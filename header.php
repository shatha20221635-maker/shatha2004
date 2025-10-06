<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>نظام إدارة الأخبار</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Tajawal',sans-serif;
    /* 🔹 خلفية بتدرج كحلي ↔ تركواز */
    background: linear-gradient(135deg, #001f3f 0%, #20c997 100%);
    background-attachment: fixed;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}
.card-glass{
    background: rgba(255,255,255,0.85);  /* أبيض شبه شفاف */
    border: 1px solid rgba(255,255,255,0.25);
    border-radius:20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    padding:2.5rem;
    max-width:450px;
    width:100%;
    backdrop-filter: blur(15px);
}
.card-glass h2{
    color:#001f3f; /* كحلي */
    text-align:center;
    font-weight:bold;
    margin-bottom:1.5rem;
}
.form-label{
    color:#001f3f;
    font-weight:600;
}
.form-control{
    background: rgba(255,255,255,0.95);
    border:1px solid #ccd6dd;
    border-radius:10px;
}
.form-control:focus{
    border-color:#20c997; /* تركواز */
    box-shadow:0 0 0 .2rem rgba(32,201,151,.25);
}
.btn-primary{
    background:#001f3f; /* كحلي */
    border:none;
    border-radius:30px;
    font-weight:bold;
    transition:0.3s;
}
.btn-primary:hover{
    background:#20c997; /* تركواز عند التحويم */
    color:#001f3f;
}
.link{
    color:#20c997;
    text-decoration:none;
}
.link:hover{text-decoration:underline;}


</style>
</head>
<body>

