<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// حماية الصفحة: إذا لم يكن هناك جلسة نشطة، يتم طرده لصفحة اللوجن
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div style="margin-bottom: 30px;">
    <h1 style="color: var(--primary-color); margin-bottom: 10px;">لوحة التحكم الرئيسية</h1>
    <p>أهلاً بك مجدداً في نظام إدارة الإرشاد الأكاديمي. يمكنك إدارة كافة موديولات النظام من هنا.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
    
    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">الأقسام الاكاديمية</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">إدارة الأقسام وإضافتها</p>
        <a href="departments.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">المرشدين الأكاديميين</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">متابعة بيانات وتوزيع المرشدين</p>
        <a href="advisors.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">إدارة الطلاب</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">إضافة وتعديل بيانات الطلاب الجامعية</p>
        <a href="students.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">المساقات الدراسية</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">تنظيم الخطط والمساقات المطروحة</p>
        <a href="courses.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">تسجيل المواد</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">تسجيل الطلاب في المساقات الفصلية</p>
        <a href="registration.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

    <div class="card" style="text-align: center;">
        <h3 style="color: var(--primary-color); margin-bottom: 10px;">جلسات الإرشاد</h3>
        <p style="font-size: 14px; margin-bottom: 15px;">توثيق الجلسات الاستشارية والتوصيات</p>
        <a href="sessions.php" style="display: inline-block; background: var(--secondary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px;">إدارة</a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>