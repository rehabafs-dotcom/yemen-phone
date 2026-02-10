<?php
session_start();
session_destroy(); // هذا الأمر ينهي الجلسة ويمسح كلمة المرور من ذاكرة المتصفح
header("Location: login.php"); // يعيدك تلقائياً لصفحة تسجيل الدخول
exit;
?>