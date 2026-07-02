
<?php
/*
 * Full Name: Noor Abdalfatah Abdallah Abujahal
 * University ID: 20222430
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إذا كان المستخدم مسجل دخوله مسبقاً، يتم توجيهه للوحة التحكم فوراً
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

// التحقق عند إرسال النموذج (Form Submission)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // حساب افتراضي لتسجيل الدخول (يمكنك تعديله بحسب الرغبة)
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}

// تضمين الهيدر المشترك
include 'includes/header.php';
?>

<div class="card" style="max-width: 450px; margin: 60px auto; padding: 30px;">
    <h2 style="text-align: center; margin-bottom: 20px; color: var(--primary-color);">تسجيل الدخول للنظام</h2>
    
    <?php if (!empty($error)): ?>
        <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label for="username" style="font-weight: 600; font-size: 14px;">اسم المستخدم:</label>
            <input type="text" id="username" name="username" required style="padding: 10px; border: 1px solid var(--light-gray); border-radius: 4px; font-size: 15px;">
        </div>

        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label for="password" style="font-weight: 600; font-size: 14px;">كلمة المرور:</label>
            <input type="password" id="password" name="password" required style="padding: 10px; border: 1px solid var(--light-gray); border-radius: 4px; font-size: 15px;">
        </div>

        <button type="submit" style="background-color: var(--primary-color); color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; transition: background 0.3s;">
            دخول
        </button>
    </form>
</div>

<?php 
// تضمين الفوتر المشترك
include 'includes/footer.php'; 
?>