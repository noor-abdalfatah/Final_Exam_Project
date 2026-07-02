<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// تدمير الجلسة بالكامل
session_unset();
session_destroy();

// التوجيه لصفحة تسجيل الدخول
header("Location: login.php");
exit();
?>