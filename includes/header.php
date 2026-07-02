<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الإرشاد الأكاديمي</title>
    <link rel="stylesheet" href="/final_exam/css/style.css">
</head>
<body>

<header>
    <div class="nav-container">
        <div class="logo">
            <h2>نظام الإرشاد الأكاديمي</h2>
        </div>
       <nav>
    <ul>
        <li><a href="reports.php">الرئيسية</a></li>
        <li><a href="departments.php">الأقسام</a></li>
        <li><a href="advisors.php">المرشدين</a></li>
        <li><a href="students.php">الطلاب</a></li>
        <li><a href="courses.php">المساقات</a></li>
        <li><a href="registration.php">التسجيل</a></li>
        <li><a href="sessions.php">جلسات الإرشاد</a></li>
        <li><a href="search.php">البحث</a></li>
        
        <li><a href="reports.php">عن النظام</a></li>
        <li><a href="logout.php" style="color: #ef4444; font-weight: bold;">تسجيل الخروج</a></li>
    </ul>
</nav>
    </div>
</header>

<main>