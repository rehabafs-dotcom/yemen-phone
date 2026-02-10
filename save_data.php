<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. استقبال البيانات وتطهيرها من الفراغات الزائدة
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $city     = trim($_POST['city']);
    $operator = trim($_POST['operator']);

    // 2. استخدام "الاستعلامات المُجهزة" (Prepared Statements) لحماية الكود
    // العلامات (?) تعمل كحواجز أمان تمنع حقن كود SQL خبيث
    $stmt = mysqli_prepare($conn, "INSERT INTO contacts (name, phone_number, city, operator) VALUES (?, ?, ?, ?)");
    
    // 3. ربط البيانات بالعلامات (s تعني String أي نص)
    mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $city, $operator);

    // 4. تنفيذ الاستعلام
    if (mysqli_stmt_execute($stmt)) {
        echo "<div style='text-align:center; margin-top:50px; direction:rtl;'>";
        echo "<h2 style='color:green;'>✅ تم حفظ الرقم بأمان!</h2>";
        echo "<a href='index.php'>العودة للرئيسية</a> | <a href='view.php'>عرض السجل</a>";
        echo "</div>";
    } else {
        echo "خطأ أمني أو تقني: " . mysqli_error($conn);
    }

    // 5. إغلاق الاستعلام
    mysqli_stmt_close($stmt);
}
?>