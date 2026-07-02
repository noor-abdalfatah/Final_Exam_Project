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

// 1. معالجة إضافة طالب جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $univ_id = trim($_POST['university_id']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $gender = $_POST['gender'];
    $dob = $_POST['date_of_birth'];
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $level = $_POST['level'];
    $cgpa = floatval($_POST['cgpa']);
    $dept_id = $_POST['department_id'] !== "" ? intval($_POST['department_id']) : null;
    $advisor_id = $_POST['advisor_id'] !== "" ? intval($_POST['advisor_id']) : null;

    if (empty($univ_id) || empty($first_name) || empty($last_name) || empty($email)) {
        $error = "الرقم الجامعي، الاسم، والإيميل حقول مطلوبة!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Students (university_id, first_name, last_name, gender, date_of_birth, email, mobile, level, cgpa, department_id, advisor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$univ_id, $first_name, $last_name, $gender, $dob, $email, $mobile, $level, $cgpa, $dept_id, $advisor_id]);
            $message = "تم إضافة الطالب بنجاح!";
        } catch (\PDOException $e) {
            $error = "حدث خطأ: " . ($e->getCode() == 23000 ? "الرقم الجامعي أو الإيميل مكرر!" : $e->getMessage());
        }
    }
}

// 2. معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Students WHERE student_id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف الطالب بنجاح!";
    } catch (\PDOException $e) {
        $error = "حدث خطأ أثناء الحذف: " . $e->getMessage();
    }
}

// جلب الأقسام والمرشدين للقوائم المنسدلة
$departments = $pdo->query("SELECT * FROM Departments ORDER BY department_name ASC")->fetchAll();
$advisors = $pdo->query("SELECT * FROM Academic_Advisors ORDER BY first_name ASC")->fetchAll();

// جلب الطلاب مع أسماء أقسامهم ومرشديهم للعرض في الجدول
$query = "SELECT s.*, d.department_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name 
          FROM Students s 
          LEFT JOIN Departments d ON s.department_id = d.department_id 
          LEFT JOIN Academic_Advisors a ON s.advisor_id = a.advisor_id 
          ORDER BY s.student_id DESC";
$students = $pdo->query($query)->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">إدارة الطلاب</h1>
    <p>إضافة طلاب جدد، وتعيين الأقسام والمرشدين الأكاديميين لهم.</p>
</div>

<?php if (!empty($message)): ?>
    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">إضافة طالب جديد</h3>
        <form action="students.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">الرقم الجامعي:</label>
                <input type="text" name="university_id" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
            </div>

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

            <div style="display: flex; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">الجنس:</label>
                    <select name="gender" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                        <option value="ذكر">ذكر</option>
                        <option value="أنثى">أنثى</option>
                    </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">تاريخ الميلاد:</label>
                    <input type="date" name="date_of_birth" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">الإيميل:</label>
                <input type="email" name="email" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; text-align: left; dir: ltr;">
            </div>

            <div style="display: flex; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">الجوال:</label>
                    <input type="text" name="mobile" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">المستوى الدراسى:</label>
                    <select name="level" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                        <option value="سنة أولى">سنة أولى</option>
                        <option value="سنة ثانية">سنة ثانية</option>
                        <option value="سنة ثالثة">سنة ثالثة</option>
                        <option value="سنة رابعة">سنة رابعة</option>
                        <option value="سنة خامسة">سنة خامسة</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
    <label style="font-size: 14px; font-weight: 600;">المعدل التراكمي:</label>
    <input type="text" name="cgpa" placeholder="00.00" dir="ltr" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; text-align: left;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
</div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">القسم:</label>
                <select name="department_id" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                    <option value="">-- اختر القسم --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">المرشد الأكاديمي:</label>
                <select name="advisor_id" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                    <option value="">-- اختر المرشد --</option>
                    <?php foreach ($advisors as $adv): ?>
                        <option value="<?php echo $adv['advisor_id']; ?>"><?php echo htmlspecialchars($adv['first_name'] . ' ' . $adv['last_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="add_student" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 5px;">حفظ الطالب</button>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة الطلاب الحالية</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 12px;">
            <thead>
                <tr style="background-color: var(--light-gray); color: var(--text-color);">
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">الرقم الجامعي</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">الاسم</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">المستوى</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">المعدل</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">القسم</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">المرشد</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1; text-align: center;">العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) == 0): ?>
                    <tr>
                        <td colspan="7" style="padding: 15px; text-align: center; color: #94a3b8;">لا يوجد طلاب مضافين حالياً.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $stu): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 8px; font-family: monospace;"><?php echo htmlspecialchars($stu['university_id']); ?></td>
                            <td style="padding: 8px; font-weight: 500;"><?php echo htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name']); ?></td>
                            <td style="padding: 8px;"><?php echo htmlspecialchars($stu['level']); ?></td>
                            <td style="padding: 8px; font-weight: bold; color: var(--secondary-color);"><?php echo htmlspecialchars($stu['cgpa']); ?></td>
                            <td style="padding: 8px;"><?php echo htmlspecialchars($stu['department_name'] ?? 'غير محدد'); ?></td>
                            <td style="padding: 8px; color: #475569;"><?php echo htmlspecialchars($stu['advisor_name'] ?? 'غير معين'); ?></td>
                            <td style="padding: 8px; text-align: center;">
                                <a href="students.php?delete=<?php echo $stu['student_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا الطالب؟')" style="color: #ef4444; text-decoration: none;">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>