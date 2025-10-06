<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'header.php';
?>

<div class="card-glass">
   <h2>تسجيل الدخول</h2>
   <form action="check_login.php" method="post">
      <div class="mb-3">
         <label class="form-label">البريد الإلكتروني</label>
         <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
         <label class="form-label">كلمة المرور</label>
         <input type="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary w-100 py-2">دخول</button>
      
      
   </form>

   <p class="mt-3 text-center">
       لا تملك حساباً؟
       <a href="register.php" class="link">إنشاء حساب جديد</a>
        
   </p>
</div>



