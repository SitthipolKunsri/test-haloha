
<?php 
require 'config.php'; 
$error = "";

// ตรวจสอบว่าล็อกอินค้างไว้หรือไม่
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin.php");
    else header("Location: home.php");
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['fullname'];
        
        if ($user['role'] == 'admin') header("Location: admin.php");
        else header("Location: home.php");
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryGo - เข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-indigo-600 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white w-full max-w-md rounded-3xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-indigo-100 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">LibraryGo</h1>
            <p class="text-slate-500 text-sm">เข้าสู่ระบบเพื่อใช้งานห้องสมุด</p>
        </div>

        <?php if($error): ?>
            <div class="bg-rose-100 text-rose-600 p-4 rounded-2xl text-sm mb-6 text-center font-medium animate-pulse"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Username</label>
                <input type="text" name="username" placeholder="กรอกชื่อผู้ใช้" required class="w-full px-5 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Password</label>
                <input type="password" name="password" placeholder="กรอกรหัสผ่าน" required class="w-full px-5 py-4 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
            </div>
            <button type="submit" name="login" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">เข้าสู่ระบบ</button>
        </form>

        <div class="mt-10 text-center">
            <p class="text-sm text-slate-400">ยังไม่มีบัญชีผู้ใช้งาน?</p>
            <a href="register.php" class="text-indigo-600 font-bold hover:underline mt-1 inline-block">สมัครสมาชิกใหม่ที่นี่</a>
        </div>
    </div>
</body>
</html>
