<?php
session_start();
// التأكد من أن الأدمن هو من يقوم بالحذف
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    exit("غير مسموح لك بالوصول");
}

include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // استعلام الحذف الآمن
    $stmt = mysqli_prepare($conn, "DELETE FROM contacts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        // العودة لصفحة العرض بعد الحذف بنجاح
        header("Location: view.php?msg=deleted");
        exit;
    } else {
        echo "خطأ في الحذف: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>