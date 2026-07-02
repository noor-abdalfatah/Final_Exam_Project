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

try {
    // 1. جلب الإحصائيات السريعة (Count Queries)
    $total_students = $pdo->query("SELECT COUNT(*) FROM Students")->fetchColumn();
    $total_advisors = $pdo->query("SELECT COUNT(*) FROM Academic_Advisors")->fetchColumn();
    $total_departments = $pdo->query("SELECT COUNT(*) FROM Departments")->fetchColumn();
    $total_registrations = $pdo->query("SELECT COUNT(*) FROM Student_Registration")->fetchColumn();
    $total_sessions = $pdo->query("SELECT COUNT(*) FROM Academic_Advising_Sessions")->fetchColumn();

    // 2. جلب توزيع الطلاب حسب المستويات الدراسية لعرضها كتقرير مبسط
    $level_stmt = $pdo->query("SELECT level, COUNT(*) as count FROM Students GROUP BY level");
    $students_by_level = $level_stmt->fetchAll();

    // 3. جلب أعلى الطلاب معدلاً (Top Students) لتكريمهم أو متابعتهم في التقرير
    $top_students = $pdo->query("SELECT s.*, d.department_name 
                                 FROM Students s 
                                 LEFT JOIN Departments d ON s.department_id = d.department_id 
                                 ORDER BY s.cgpa DESC LIMIT 5")->fetchAll();

} catch (\PDOException $e) {
    die("حدث خطأ أثناء جلب التقارير: " . $e->getMessage());
}
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">التقارير والإحصائيات الشاملة</h1>
    <p>ملخص رقمي فوري عن حالة نظام الإرشاد الأكاديمي والبيانات المسجلة.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
    <div class="card" style="text-align: center; border-top: 4px solid var(--primary-color);">
        <h4 style="color: #64748b; margin-bottom: 5px;">إجمالي الطلاب</h4>
        <p style="font-size: 28px; font-weight: bold; color: var(--primary-color); margin: 0;"><?php echo $total_students; ?></p>
    </div>

    <div class="card" style="text-align: center; border-top: 4px solid var(--secondary-color);">
        <h4 style="color: #64748b; margin-bottom: 5px;">المرشدين الأكاديميين</h4>
        <p style="font-size: 28px; font-weight: bold; color: var(--secondary-color); margin: 0;"><?php echo $total_advisors; ?></p>
    </div>

    <div class="card" style="text-align: center; border-top: 4px solid #10b981;">
        <h4 style="color: #64748b; margin-bottom: 5px;">الأقسام الأكاديمية</h4>
        <p style="font-size: 28px; font-weight: bold; color: #10b981; margin: 0;"><?php echo $total_departments; ?></p>
    </div>

    <div class="card" style="text-align: center; border-top: 4px solid #f59e0b;">
        <h4 style="color: #64748b; margin-bottom: 5px;">المساقات المسجلة</h4>
        <p style="font-size: 28px; font-weight: bold; color: #f59e0b; margin: 0;"><?php echo $total_registrations; ?></p>
    </div>

    <div class="card" style="text-align: center; border-top: 4px solid #8b5cf6;">
        <h4 style="color: #64748b; margin-bottom: 5px;">جلسات الإرشاد</h4>
        <p style="font-size: 28px; font-weight: bold; color: #8b5cf6; margin: 0;"><?php echo $total_sessions; ?></p>
    </div>

</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">الطلاب حسب المستوى</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 13px;">
            <thead>
                <tr style="background-color: var(--light-gray);">
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1;">المستوى</th>
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1; text-align: center;">عدد الطلاب</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students_by_level) == 0): ?>
                    <tr>
                        <td colspan="2" style="padding: 10px; text-align: center; color: #94a3b8;">لا توجد بيانات.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students_by_level as $lvl): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 8px; font-weight: 500;"><?php echo htmlspecialchars($lvl['level']); ?></td>
                            <td style="padding: 8px; text-align: center; font-weight: bold; color: var(--primary-color);"><?php echo $lvl['count']; ?> طالب</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">قائمة الطلاب الأعلى معدلاً (Top 5)</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 13px;">
            <thead>
                <tr style="background-color: var(--light-gray);">
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1;">الرقم الجامعي</th>
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1;">اسم الطالب</th>
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1;">القسم</th>
                    <th style="padding: 8px; border-bottom: 1px solid #cbd5e1; text-align: center;">المعدل</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($top_students) == 0): ?>
                    <tr>
                        <td colspan="4" style="padding: 15px; text-align: center; color: #94a3b8;">لا توجد سجلات طلاب حالياً.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($top_students as $st): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 8px; font-family: monospace;"><?php echo htmlspecialchars($st['university_id']); ?></td>
                            <td style="padding: 8px; font-weight: 500;"><?php echo htmlspecialchars($st['first_name'] . ' ' . $st['last_name']); ?></td>
                            <td style="padding: 8px; color: #475569;"><?php echo htmlspecialchars($st['department_name'] ?? 'غير محدد'); ?></td>
                            <td style="padding: 8px; text-align: center; font-weight: bold; color: #10b981;"><?php echo htmlspecialchars($st['cgpa']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>