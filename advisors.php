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

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$message = "";
$error = "";

// 1. معالجة إضافة مرشد جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_advisor'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['university_email']);
    $office = trim($_POST['office_number']);
    $phone = trim($_POST['phone_number']);
    $dept_id = $_POST['department_id'] !== "" ? intval($_POST['department_id']) : null;

    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error = "الاسم الأول والاسم الأخير والإيميل حقول مطلوبة!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Academic_Advisors (first_name, last_name, university_email, office_number, phone_number, department_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$first_name, $last_name, $email, $office, $phone, $dept_id]);
            $message = "تم إضافة المرشد الأكاديمي بنجاح!";
        } catch (\PDOException $e) {
            $error = "حدث خطأ: " . ($e->getCode() == 23000 ? "الإيميل الجامعي مستخدم مسبقاً!" : $e->getMessage());
        }
    }
}

// 2. معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Academic_Advisors WHERE advisor_id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف المرشد بنجاح!";
    } catch (\PDOException $e) {
        $error = "لا يمكن حذف المرشد لارتباطه بطلاب أو جلسات إرشادية!";
    }
}

// جلب الأقسام لعرضها في القائمة المنسدلة (Dropdown)
$depts_stmt = $pdo->query("SELECT * FROM Departments ORDER BY department_name ASC");
$departments = $depts_stmt->fetchAll();

// جلب المرشدين مع اسم القسم الخاص بهم للعرض في الجدول
$query = "SELECT a.*, d.department_name 
          FROM Academic_Advisors a 
          LEFT JOIN Departments d ON a.department_id = d.department_id 
          ORDER BY a.advisor_id DESC";
$advisors = $pdo->query($query)->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">إدارة المرشدين الأكاديميين</h1>
    <p>يمكنك إضافة مرشدين أكاديميين وتعيينهم للأقسام المختلفة.</p>
</div>

<?php if (!empty($message)): ?>
    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة مرشد جديد</h3>
        <form action="advisors.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">الاسم الأول:</label>
                    <input type="text" name="first_name" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">الاسم الأخير:</label>
                    <input type="text" name="last_name" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">الإيميل الجامعي:</label>
                <input type="email" name="university_email" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; text-align: left; dir: ltr;">
            </div>

            <div style="display: flex; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">رقم المكتب:</label>
                    <input type="text" name="office_number" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">رقم الجوال:</label>
                    <input type="text" name="phone_number" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">القسم التابع له:</label>
                <select name="department_id" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                    <option value="">-- اختر القسم --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="add_advisor" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 5px;">حفظ المرشد</button>
        </form>
    </div>

    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة المرشدين الحالية</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 13px;">
            <thead>
                <tr style="background-color: var(--light-gray); color: var(--text-color);">
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الاسم</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الإيميل الجامعي</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">المكتب</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">القسم</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1; text-align: center;">العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($advisors) == 0): ?>
                    <tr>
                        <td colspan="5" style="padding: 15px; text-align: center; color: #94a3b8;">لا يوجد مرشدين مضافين حالياً.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($advisors as $adv): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 10px; font-weight: 500;"><?php echo htmlspecialchars($adv['first_name'] . ' ' . $adv['last_name']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($adv['university_email']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($adv['office_number']); ?></td>
                            <td style="padding: 10px;"><span style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px;"><?php echo htmlspecialchars($adv['department_name'] ?? 'غير معين'); ?></span></td>
                            <td style="padding: 10px; text-align: center;">
                                <a href="advisors.php?delete=<?php echo $adv['advisor_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا المرشد؟')" style="color: #ef4444; text-decoration: none;">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>