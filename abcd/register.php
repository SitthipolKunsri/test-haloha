
<?php 
require 'config.php'; 
$error = "";
$success = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['reg_name']);
    $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
    $password = mysqli_real_escape_string($conn, $_POST['reg_password']);
    
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "ชื่อผู้ใช้นี้มีในระบบแล้ว กรุณาใช้ชื่ออื่น";
    } else {
        $sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$password', '$name', 'user')";
        if (mysqli_query($conn, $sql)) {
            $success = "สมัครสมาชิกสำเร็จ! กำลังพากลับไปหน้าเข้าสู่ระบบ...";
            header("refresh:2;url=index.php");
        } else {
            $error = "เกิดข้อผิดพลาดในการสมัครสมาชิก";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryGo - สมัครสมาชิก</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white w-full max-w-md rounded-3xl p-8 shadow-xl border border-slate-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-600 uppercase tracking-tight">Register</h1>
            <p class="text-slate-500 text-sm">สร้างบัญชีเพื่อเริ่มต้นใช้งาน</p>
        </div>

        <?php if($error): ?>
            <div class="bg-rose-100 text-rose-600 p-4 rounded-2xl text-sm mb-6 text-center font-medium"><?= $error ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="bg-emerald-100 text-emerald-600 p-4 rounded-2xl text-sm mb-6 text-center font-medium"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Full Name</label>
                <input type="text" name="reg_name" placeholder="ชื่อ-นามสกุล ของคุณ" required class="w-full px-5 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Username</label>
                <input type="text" name="reg_username" placeholder="ตั้งชื่อผู้ใช้ของคุณ" required class="w-full px-5 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Password</label>
                <input type="password" name="reg_password" placeholder="ตั้งรหัสผ่าน" required class="w-full px-5 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
            </div>
            <button type="submit" name="register" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg hover:bg-slate-800 active:scale-95 transition-all mt-4">ยืนยันสมัครสมาชิก</button>
        </form>

        <div class="mt-8 text-center pt-6 border-t border-slate-50">
            <p class="text-sm text-slate-400">มีบัญชีอยู่แล้ว?</p>
            <a href="index.php" class="text-indigo-600 font-bold hover:underline mt-1 inline-block">กลับไปหน้าเข้าสู่ระบบ</a>
        </div>
    </div>
</body>
</html>
