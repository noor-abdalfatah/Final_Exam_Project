<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// حماية الصفحة
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// تعديل التضمين باستخدام المسار الحقيقي للمجلد
include __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$message = "";
$error = "";

// 1. معالجة الإضافة (Add Department)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_department'])) {
    // التحقق من المدخلات وحمايتها (Input Validation)
    $dept_name = trim($_POST['department_name']);
    $dept_code = trim($_POST['department_code']);
    $office_loc = trim($_POST['office_location']);

    if (empty($dept_name) || empty($dept_code)) {
        $error = "اسم القسم ورمزه مطلوبان!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Departments (department_name, department_code, office_location) VALUES (?, ?, ?)");
            $stmt->execute([$dept_name, $dept_code, $office_loc]);
            $message = "تم إضافة القسم بنجاح!";
        } catch (\PDOException $e) {
            // معالجة الخطأ في حال تكرار رمز القسم (Unique Constraint)
            $error = "حدث خطأ: " . ($e->getCode() == 23000 ? "رمز القسم موجود مسبقاً!" : $e->getMessage());
        }
    }
}

// 2. معالجة الحذف (Delete Department)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Departments WHERE department_id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف القسم بنجاح!";
    } catch (\PDOException $e) {
        $error = "لا يمكن حذف هذا القسم لارتباطه ببيانات أخرى!";
    }
}

// 3. جلب جميع الأقسام لعرضها في الجدول
$stmt = $pdo->query("SELECT * FROM Departments ORDER BY department_id DESC");
$departments = $stmt->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">إدارة الأقسام الأكاديمية</h1>
    <p>يمكنك إضافة أقسام جديدة أو إدارة الأقسام الحالية من هنا.</p>
</div>

<?php if (!empty($message)): ?>
    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة قسم جديد</h3>
        <form action="departments.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">اسم القسم:</label>
                <input type="text" name="department_name" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">رمز القسم (Code):</label>
                <input type="text" name="department_code" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">موقع المكتب:</label>
                <input type="text" name="office_location" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
            </div>
            <button type="submit" name="add_department" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 5px;">حفظ القسم</button>
        </form>
    </div>

    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة الأقسام الحالية</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 14px;">
            <thead>
                <tr style="background-color: var(--light-gray); color: var(--text-color);">
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الرقم</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">اسم القسم</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الرمز</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الموقع</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1; text-align: center;">العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($departments) == 0): ?>
                    <tr>
                        <td colspan="5" style="padding: 15px; text-align: center; color: #94a3b8;">لا توجد أقسام مضافة حالياً.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($departments as $dept): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 10px;"><?php echo $dept['department_id']; ?></td>
                            <td style="padding: 10px; font-weight: 500;"><?php echo htmlspecialchars($dept['department_name']); ?></td>
                            <td style="padding: 10px;"><span style="background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-family: monospace;"><?php echo htmlspecialchars($dept['department_code']); ?></span></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($dept['office_location']); ?></td>
                            <td style="padding: 10px; text-align: center;">
                                <a href="departments.php?delete=<?php echo $dept['department_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا القسم؟')" style="color: #ef4444; text-decoration: none; font-size: 13px;">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>