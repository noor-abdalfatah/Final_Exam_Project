<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    $credit_hours = intval($_POST['credit_hours']);
    $dept_id = $_POST['department_id'] !== "" ? intval($_POST['department_id']) : null;

    if (empty($course_code) || empty($course_name) || $credit_hours <= 0) {
        $error = "جميع الحقول مطلوبة!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Courses (course_code, course_name, credit_hours, department_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$course_code, $course_name, $credit_hours, $dept_id]);
            $message = "تم إضافة المساق بنجاح!";
        } catch (\PDOException $e) {
            $error = "حدث خطأ: " . ($e->getCode() == 23000 ? "رمز المساق مكرر!" : $e->getMessage());
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Courses WHERE course_id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف المساق بنجاح!";
    } catch (\PDOException $e) {
        $error = "لا يمكن حذف المساق لارتباطه بعمليات تسجيل طلاب!";
    }
}

$departments = $pdo->query("SELECT * FROM Departments ORDER BY department_name ASC")->fetchAll();
$courses = $pdo->query("SELECT c.*, d.department_name FROM Courses c LEFT JOIN Departments d ON c.department_id = d.department_id ORDER BY c.course_id DESC")->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">إدارة المساقات الدراسية</h1>
</div>

<?php if (!empty($message)): ?><div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div><?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة مساق جديد</h3>
        <form action="courses.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            <div>
                <label>رمز المساق:</label>
                <input type="text" name="course_code" required style="text-transform: uppercase;">
            </div>
            <div>
                <label>اسم المساق:</label>
                <input type="text" name="course_name" required>
            </div>
            <div>
                <label>الساعات المعتمدة:</label>
                <input type="number" min="1" max="5" name="credit_hours" required>
            </div>
            <div>
                <label>القسم:</label>
                <select name="department_id">
                    <option value="">-- اختر القسم --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="add_course" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold;">حفظ المساق</button>
        </form>
    </div>

    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة المساقات</h3>
        <table>
            <thead>
                <tr>
                    <th>الرمز</th>
                    <th>اسم المساق</th>
                    <th>الساعات</th>
                    <th>القسم</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $crs): ?>
                    <tr>
                        <td style="font-family: monospace; font-weight: bold;"><?php echo htmlspecialchars($crs['course_code']); ?></td>
                        <td><?php echo htmlspecialchars($crs['course_name']); ?></td>
                        <td><?php echo htmlspecialchars($crs['credit_hours']); ?></td>
                        <td><?php echo htmlspecialchars($crs['department_name'] ?? 'عام'); ?></td>
                        <td><a href="courses.php?delete=<?php echo $crs['course_id']; ?>" onclick="return confirm('هل أنت متأكد؟')" style="color: #ef4444; text-decoration: none;">حذف</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>