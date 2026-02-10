<?php
session_start();
// 1. حماية الصفحة بكلمة المرور
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php'; // الاتصال بقاعدة البيانات

// 2. كود البحث
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
}

if (!empty($search_query)) {
    $sql = "SELECT * FROM contacts WHERE name LIKE ? OR phone_number LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $search_param = "%$search_query%";
    mysqli_stmt_bind_param($stmt, "ss", $search_param, $search_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM contacts ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دليل الهاتف - عرض وحذف</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; text-align: right; }
        .container { max-width: 950px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .search-box { margin-bottom: 20px; display: flex; gap: 10px; }
        .search-box input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .search-box button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #007bff; color: white; }
        .btn-add { background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .btn-logout { background-color: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; float: left; }
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: bold; font-size: 14px; }
        .btn-delete:hover { color: #a71d2a; }
    </style>
</head>
<body>

<div class="container">
    <a href="logout.php" class="btn-logout">تسجيل الخروج</a>
    <h2>📖 سجل الأرقام (لوحة التحكم)</h2>
    
    <a href="index.php" class="btn-add">➕ إضافة رقم جديد</a>
    <br><br>

    <form class="search-box" method="GET" action="view.php">
        <input type="text" name="search" placeholder="ابحث عن اسم أو رقم..." value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit">بحث</button>
    </form>
    
    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>المحافظة</th>
                <th>الشركة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['city']); ?></td>
                        <td><?php echo htmlspecialchars($row['operator']); ?></td>
                        <td>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('هل أنت متأكد من حذف هذا الرقم نهائياً؟')">
                               🗑️ حذف
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5'>لا توجد نتائج لعرضها</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>