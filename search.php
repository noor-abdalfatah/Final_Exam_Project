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

$search_query = "";
$results = [];

if (isset($_GET['search'])) {
    $search_query = trim($_GET['search_keyword']);
    
    if (!empty($search_query)) {
        // البحث عن الطالب بالاسم أو الرقم الجامعي باستخدام LIKE
        $stmt = $pdo->prepare("SELECT s.*, d.department_name, CONCAT(a.first_name, ' ', a.last_name) AS advisor_name 
                               FROM Students s
                               LEFT JOIN Departments d ON s.department_id = d.department_id
                               LEFT JOIN Academic_Advisors a ON s.advisor_id = a.advisor_id
                               WHERE s.university_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?");
        $param = "%" . $search_query . "%";
        $stmt->execute([$param, $param, $param]);
        $results = $stmt->fetchAll();
    }
}
?>

<div style="margin-bottom: 20px;">
    <h1 style="color: var(--primary-color);">البحث المتقدم عن الطلاب</h1>
    <p>البحث الفوري عن بيانات الطلاب بوضع الرقم الجامعي أو الاسم.</p>
</div>

<div class="card" style="max-width: 600px; margin-bottom: 30px;">
    <form action="search.php" method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="search_keyword" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="أدخل الرقم الجامعي أو اسم الطالب..." required style="flex: 1; padding: 10px; border: 1px solid var(--light-gray); border-radius: 4px; font-size: 14px;">
        <button type="submit" name="search" style="background-color: var(--primary-color); color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">بحث</button>
    </form>
</div>

<?php if (isset($_GET['search'])): ?>
    <div class="card">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">نتائج البحث عن: (<?php echo htmlspecialchars($search_query); ?>)</h3>
        
        <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 13px;">
            <thead>
                <tr style="background-color: var(--light-gray); color: var(--text-color);">
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">الرقم الجامعي</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">اسم الطالب</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">القسم</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">المرشد الأكاديمي</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">المعدل التراكمي</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($results) == 0): ?>
                    <tr>
                        <td colspan="5" style="padding: 15px; text-align: center; color: #ef4444; font-weight: bold;">لم يتم العثور على أي نتائج تطابق هذا البحث.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($results as $row): ?>
                        <tr style="border-bottom: 1px solid var(--light-gray);">
                            <td style="padding: 10px; font-family: monospace; font-weight: bold;"><?php echo htmlspecialchars($row['university_id']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($row['department_name'] ?? 'غير محدد'); ?></td>
                            <td style="padding: 10px; color: #475569;"><?php echo htmlspecialchars($row['advisor_name'] ?? 'غير معين'); ?></td>
                            <td style="padding: 10px; font-weight: bold; color: var(--secondary-color);"><?php echo htmlspecialchars($row['cgpa']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>