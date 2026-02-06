
<?php 
require 'config.php'; 
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: index.php");

// จัดการเพิ่มหนังสือ
if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    
    // ค่าเริ่มต้นถ้าไม่มีการอัปโหลดรูป (ใช้รูปสุ่ม)
    $image_url = "https://picsum.photos/seed/".rand(1,999)."/400/600";
    
    // ตรวจสอบการอัปโหลดไฟล์
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
        $target_dir = "uploads/";
        
        // สร้างโฟลเดอร์ถ้ายังไม่มี
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = pathinfo($_FILES["book_image"]["name"], PATHINFO_EXTENSION);
        $new_filename = "book_" . time() . "_" . rand(100, 999) . "." . $file_ext;
        $target_file = $target_dir . $new_filename;
        
        // ย้ายไฟล์ที่อัปโหลดไปยังโฟลเดอร์เป้าหมาย
        if (move_uploaded_file($_FILES["book_image"]["tmp_name"], $target_file)) {
            $image_url = $target_file; // เปลี่ยนไปใช้ที่อยู่ไฟล์ในเครื่องเรา
        }
    }
    
    $sql = "INSERT INTO books (title, author, category, image_url) VALUES ('$title', '$author', '$cat', '$image_url')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('เพิ่มหนังสือสำเร็จ!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');</script>";
    }
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'user'");
$active_borrows = mysqli_query($conn, "SELECT r.*, u.fullname, b.title FROM borrow_records r JOIN users u ON r.user_id = u.id JOIN books b ON r.book_id = b.id WHERE r.status = 'active'");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LibraryGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-slate-100 pb-10">
    <div class="p-6 bg-indigo-700 text-white shadow-lg sticky top-0 z-20">
        <div class="flex justify-between items-center max-w-4xl mx-auto">
            <div>
                <h1 class="text-2xl font-bold">แผงควบคุมแอดมิน</h1>
                <p class="text-indigo-200 text-xs">จัดการระบบห้องสมุดอัจฉริยะ</p>
            </div>
            <a href="logout.php" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl text-xs font-bold transition-all">ออกระบบ</a>
        </div>
    </div>

    <main class="p-6 space-y-8 max-w-4xl mx-auto">
        <!-- ฟอร์มเพิ่มหนังสือ -->
        <section class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-slate-800">เพิ่มหนังสือใหม่เข้าคลัง</h2>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">ชื่อหนังสือ</label>
                        <input type="text" name="title" placeholder="ระบุชื่อหนังสือ" required class="w-full px-4 py-3 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">ชื่อผู้แต่ง</label>
                        <input type="text" name="author" placeholder="ระบุชื่อผู้แต่ง" required class="w-full px-4 py-3 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">หมวดหมู่</label>
                    <input type="text" name="category" placeholder="เช่น นวนิยาย, เทคโนโลยี, การศึกษา" required class="w-full px-4 py-3 rounded-2xl border border-slate-100 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">อัปโหลดหน้าปกหนังสือ</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-indigo-400 transition-colors bg-slate-50">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-slate-600">
                                <label for="book_image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                    <span>อัปโหลดรูปภาพ</span>
                                    <input id="book_image" name="book_image" type="file" class="sr-only" accept="image/*">
                                </label>
                                <p class="pl-1">หรือลากไฟล์มาวาง</p>
                            </div>
                            <p class="text-xs text-slate-400">PNG, JPG, GIF ขนาดไม่เกิน 5MB</p>
                        </div>
                    </div>
                </div>
                <button type="submit" name="add_book" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 active:scale-[0.98] transition-all">บันทึกข้อมูลและเพิ่มหนังสือ</button>
            </form>
        </section>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- รายการที่ถูกยืม -->
            <section>
                <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2 h-6 bg-rose-500 rounded-full"></span>
                    รายการที่ถูกยืมอยู่
                </h2>
                <div class="space-y-3">
                    <?php if(mysqli_num_rows($active_borrows) == 0): ?>
                        <div class="bg-white p-8 rounded-3xl text-center text-slate-400 italic shadow-sm border border-slate-100">
                            ไม่มีการยืมในขณะนี้
                        </div>
                    <?php endif; ?>
                    <?php while($row = mysqli_fetch_assoc($active_borrows)): ?>
                        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between group hover:border-indigo-200 transition-all">
                            <div>
                                <p class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors"><?= $row['title'] ?></p>
                                <p class="text-xs text-slate-500">ผู้ยืม: <span class="font-semibold text-slate-700"><?= $row['fullname'] ?></span></p>
                                <p class="text-[10px] text-slate-400 mt-1">ยืมเมื่อ: <?= date('d M Y H:i', strtotime($row['borrow_date'])) ?></p>
                            </div>
                            <div class="w-8 h-8 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <!-- รายชื่อสมาชิก -->
            <section>
                <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-500 rounded-full"></span>
                    รายชื่อสมาชิก (<?= mysqli_num_rows($users) ?>)
                </h2>
                <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm border border-slate-100">
                    <?php while($user = mysqli_fetch_assoc($users)): ?>
                        <div class="p-4 border-b border-slate-50 flex justify-between items-center hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center font-bold">
                                    <?= mb_substr($user['fullname'], 0, 1, 'UTF-8') ?>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-700 text-sm"><?= $user['fullname'] ?></p>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-tighter">@<?= $user['username'] ?></p>
                                </div>
                            </div>
                            <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded-lg font-bold">MEMBER</span>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        </div>
    </main>

    <script>
        // แสดงชื่อไฟล์เมื่อเลือกรูป
        const fileInput = document.getElementById('book_image');
        fileInput.onchange = () => {
            if (fileInput.files.length > 0) {
                const fileName = fileInput.files[0].name;
                const label = fileInput.parentElement.querySelector('span');
                label.innerText = "เลือกไฟล์แล้ว: " + fileName;
                label.className = "text-emerald-600 font-bold";
            }
        };
    </script>
</body>
</html>
