<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة رقم جديد</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        h2 { color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .footer-link { margin-top: 15px; display: block; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>📞 إضافة رقم جديد</h2>
    <form action="save_data.php" method="POST">
        <input type="text" name="name" placeholder="الاسم الكامل" required>
        <input type="text" name="phone" placeholder="رقم الهاتف (مثلاً 77xxxxxxx)" required>
        <input type="text" name="city" placeholder="المحافظة (صنعاء، عدن..)" required>
        <input type="text" name="operator" placeholder="الشركة (يمن موبايل، سبأفون..)" required>
        
        <button type="submit">حفظ في الدليل</button>
    </form>
    <a href="view.php" class="footer-link">عرض جميع الأرقام المسجلة</a>
</div>

</body>
</html>