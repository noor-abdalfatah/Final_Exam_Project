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

// 1. معالجة إضافة جلسة إرشادية جديدة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_session'])) {
    $student_id = intval($_POST['student_id']);
    $advisor_id = intval($_POST['advisor_id']);
    $session_date = $_POST['session_date'];
    $session_time = $_POST['session_time'];
    $advising_notes = trim($_POST['advising_notes']);
    $recommendations = trim($_POST['recommendations']);

    if ($student_id <= 0 || $advisor_id <= 0 || empty($session_date) || empty($session_time)) {
        $error = "الطالب، المرشد، التاريخ، والوقت حقول مطلوبة!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Academic_Advising_Sessions (student_id, advisor_id, session_date, session_time, advising_notes, recommendations) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$student_id, $advisor_id, $session_date, $session_time, $advising_notes, $recommendations]);
            $message = "تم توثيق الجلسة الإرشادية بنجاح!";
        } catch (\PDOException $e) {
            $error = "حدث خطأ أثناء حفظ الجلسة: " . $e->getMessage();
        }
    }
}

// 2. معالجة الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM Academic_Advising_Sessions WHERE session_id = ?");
        $stmt->execute([$id]);
        $message = "تم حذف سجل الجلسة بنجاح!";
    } catch (\PDOException $e) {
        $error = "حدث خطأ أثناء الحذف: " . $e->getMessage();
    }
}

// جلب الطلاب والمرشدين للقوائم المنسدلة
$students_list = $pdo->query("SELECT student_id, university_id, first_name, last_name FROM Students ORDER BY first_name ASC")->fetchAll();
$advisors_list = $pdo->query("SELECT advisor_id, first_name, last_name FROM Academic_Advisors ORDER BY first_name ASC")->fetchAll();

// جلب الجلسات المسجلة لعرضها في الجدول مع ربط أسماء الطلاب والمرشدين
$query = "SELECT s.*, 
                 CONCAT(st.first_name, ' ', st.last_name) AS student_name, st.university_id,
                 CONCAT(adv.first_name, ' ', adv.last_name) AS advisor_name
          FROM Academic_Advising_Sessions s
          JOIN Students st ON s.student_id = st.student_id
          JOIN Academic_Advisors adv ON s.advisor_id = adv.advisor_id
          ORDER BY s.session_id DESC";
$sessions = $pdo->query($query)->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">توثيق جلسات الإرشاد الأكاديمي</h1>
    <p>تسجيل الجلسات الاستشارية للطلاب وكتابة التوصيات والملاحظات الأكاديمية.</p>
</div>

<?php if (!empty($message)): ?>
    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $message; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px;"><?php echo $error; ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">تسجيل جلسة جديدة</h3>
        <form action="sessions.php" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
            
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">الطالب المسترشد:</label>
                <select name="student_id" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                    <option value="">-- اختر الطالب --</option>
                    <?php foreach ($students_list as $stu): ?>
                        <option value="<?php echo $stu['student_id']; ?>"><?php echo htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name'] . ' (' . $stu['university_id'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">المرشد الأكاديمي:</label>
                <select name="advisor_id" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; background: white;">
                    <option value="">-- اختر المرشد --</option>
                    <?php foreach ($advisors_list as $adv): ?>
                        <option value="<?php echo $adv['advisor_id']; ?>"><?php echo htmlspecialchars($adv['first_name'] . ' ' . $adv['last_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">تاريخ الجلسة:</label>
                    <input type="date" name="session_date" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; flex: 1;">
                    <label style="font-size: 14px; font-weight: 600;">وقت الجلسة:</label>
                    <input type="time" name="session_time" required style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px;">
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">الملاحظات الإرشادية:</label>
                <textarea name="advising_notes" rows="3" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; resize: vertical; font-family: inherit;"></textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-size: 14px; font-weight: 600;">التوصيات المقترحة:</label>
                <textarea name="recommendations" rows="2" style="padding: 8px; border: 1px solid var(--light-gray); border-radius: 4px; resize: vertical; font-family: inherit;"></textarea>
            </div>

            <button type="submit" name="add_session" style="background-color: var(--primary-color); color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 5px;">حفظ وتوثيق الجلسة</button>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">سجلات الجلسات الحالية</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 12px;">
            <thead>
                <tr style="background-color: var(--light-gray); color: var(--text-color);">
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">الطالب</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">المرشد</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">التاريخ والوقت</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1;">الملاحظات والتوصيات</th>
                    <th style="padding: 8px; border-bottom: 2px solid #cbd5e1; text-align: center;">العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($sessions) == 0): ?>
                    <tr>
                        <td colspan="5" style="padding: 15px; text-align: center; color: #94a3b8;">لا توجد جلسات إرشادية مسجلة حالياً.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sessions as $sess): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray); vertical-align: top;">
                            <td style="padding: 8px;">
                                <span style="font-weight: 500;"><?php echo htmlspecialchars($sess['student_name']); ?></span><br>
                                <small style="color: #64748b; font-family: monospace;"><?php echo htmlspecialchars($sess['university_id']); ?></small>
                            </td>
                            <td style="padding: 8px; font-weight: 500;"><?php echo htmlspecialchars($sess['advisor_name']); ?></td>
                            <td style="padding: 8px;">
                                <span><?php echo htmlspecialchars($sess['session_date']); ?></span><br>
                                <small style="color: #64748b;"><?php echo htmlspecialchars($sess['session_time']); ?></small>
                            </td>
                            <td style="padding: 8px; max-width: 250px;">
                                <strong>ملاحظات:</strong> <?php echo nl2br(htmlspecialchars($sess['advising_notes'])); ?><br>
                                <strong>توصيات:</strong> <span style="color: var(--secondary-color);"><?php echo nl2br(htmlspecialchars($sess['recommendations'])); ?></span>
                            </td>
                            <td style="padding: 8px; text-align: center;">
                                <a href="sessions.php?delete=<?php echo $sess['session_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف سجل هذه الجلسة الإرشادية؟')" style="color: #ef4444; text-decoration: none;">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>