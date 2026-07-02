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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_course'])) {
    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);
    $semester = trim($_POST['semester']);
    $academic_year = trim($_POST['academic_year']);
    $reg_date = date('Y-m-d');

    if ($student_id <= 0 || $course_id <= 0 || empty($semester) || empty($academic_year)) {
        $error = "جميع الحقول مطلوبة!";
    } else {
        try {
            $check = $pdo->prepare("SELECT * FROM Student_Registration WHERE student_id = ? AND course_id = ? AND semester = ? AND academic_year = ?");
            $check->execute([$student_id, $course_id, $semester, $academic_year]);
            
            if ($check->rowCount() > 0) {
                $error = "هذا الطالب مسجل في هذا المساق بالفعل في هذا الفصل!";
            } else {
                $stmt = $pdo->prepare("INSERT INTO Student_Registration (student_id, course_id, semester, academic_year, registration_date) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$student_id, $course_id, $semester, $academic_year, $reg_date]);
                $message = "تم تسجيل المساق بنجاح!";
            }
        } catch (\PDOException $e) {
            $error = "حدث خطأ: " . $e->getMessage();
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Student_Registration WHERE registration_id = ?");
        $stmt->execute([$id]);
        $message = "تم إلغاء التسجيل بنجاح!";
    } catch (\PDOException $e) {
        $error = "حدث خطأ أثناء إلغاء التسجيل.";
    }
}

$students_list = $pdo->query("SELECT student_id, university_id, first_name, last_name FROM Students ORDER BY first_name ASC")->fetchAll();
$courses_list = $pdo->query("SELECT course_id, course_code, course_name FROM Courses ORDER BY course_name ASC")->fetchAll();
$registrations = $pdo->query("SELECT r.*, s.university_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name, c.course_code, c.course_name FROM Student_Registration r JOIN Students s ON r.student_id = s.student_id JOIN Courses c ON r.course_id = c.course_id ORDER BY r.registration_id DESC")->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">تسجيل المساقات للطلاب</h1>
</div>

<?php if (!empty($message)): ?><div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div><?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">تسجيل جديد</h3>
        <form action="registration.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            <div>
                <label>الطالب:</label>
                <select name="student_id" required>
                    <option value="">-- اختر الطالب --</option>
                    <?php foreach ($students_list as $stu): ?>
                        <option value="<?php echo $stu['student_id']; ?>"><?php echo htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name'] . ' (' . $stu['university_id'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>المساق:</label>
                <select name="course_id" required>
                    <option value="">-- اختر المساق --</option>
                    <?php foreach ($courses_list as $crs): ?>
                        <option value="<?php echo $crs['course_id']; ?>"><?php echo htmlspecialchars($crs['course_code'] . ' - ' . $crs['course_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>الفصل الدراسي:</label>
                <select name="semester" required>
                    <option value="الفصل الأول">الفصل الأول</option>
                    <option value="الفصل الثاني">الفصل الثاني</option>
                </select>
            </div>
            <div>
                <label>العام الأكاديمي:</label>
                <input type="text" name="academic_year" value="2026/2027" required>
            </div>
            <button type="submit" name="register_course" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold;">إتمام التسجيل</button>
        </form>
    </div>

    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">السجلات الحالية</h3>
        <table>
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>المساق</th>
                    <th>الفصل</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $reg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reg['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($reg['course_code'] . ' - ' . $reg['course_name']); ?></td>
                        <td><?php echo htmlspecialchars($reg['semester']); ?></td>
                        <td><a href="registration.php?delete=<?php echo $reg['registration_id']; ?>" onclick="return confirm('هل أنت متأكد؟')" style="color: #ef4444; text-decoration: none;">إلغاء</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/footer.php'; ?>