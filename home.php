
<?php 
require 'config.php'; 
if (!isset($_SESSION['user_id'])) header("Location: index.php");

// รับค่าหมวดหมู่ที่เลือกจาก URL
$cat_filter = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';

// จัดการการยืม
if (isset($_GET['borrow'])) {
    $book_id = $_GET['borrow'];
    $user_id = $_SESSION['user_id'];
    
    // ตรวจสอบว่าว่างจริงไหม
    $check = mysqli_query($conn, "SELECT status FROM books WHERE id = $book_id");
    $book = mysqli_fetch_assoc($check);
    
    if ($book['status'] == 'available') {
        mysqli_query($conn, "INSERT INTO borrow_records (user_id, book_id) VALUES ($user_id, $book_id)");
        mysqli_query($conn, "UPDATE books SET status = 'borrowed' WHERE id = $book_id");
        echo "<script>alert('ยืมหนังสือสำเร็จ!'); window.location='home.php';</script>";
    }
}

// ดึงหมวดหมู่ทั้งหมดที่มีในฐานข้อมูล
$categories_query = mysqli_query($conn, "SELECT DISTINCT category FROM books WHERE category != ''");

// สร้างคำสั่ง SQL สำหรับดึงหนังสือ (แบบกรองหมวดหมู่)
$books_sql = "SELECT * FROM books";
if ($cat_filter != '') {
    $books_sql .= " WHERE category = '$cat_filter'";
}
$books = mysqli_query($conn, $books_sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการหนังสือ - LibraryGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 pb-24">
    <header class="p-6 bg-white shadow-sm sticky top-0 z-20">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">สวัสดี, <?= $_SESSION['name'] ?></h1>
                <p class="text-slate-500 text-sm">ค้นหาหนังสือที่คุณต้องการอ่าน</p>
            </div>
            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">
                <?= mb_substr($_SESSION['name'], 0, 1, 'UTF-8') ?>
            </div>
        </div>

        <!-- แถบหมวดหมู่ (Horizontal Scroll) -->
        <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-2">
            <a href="home.php" class="px-5 py-2 rounded-full text-sm font-semibold transition-all whitespace-nowrap <?= $cat_filter == '' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' ?>">
                ทั้งหมด
            </a>
            <?php while($cat = mysqli_fetch_assoc($categories_query)): ?>
                <a href="?cat=<?= urlencode($cat['category']) ?>" 
                   class="px-5 py-2 rounded-full text-sm font-semibold transition-all whitespace-nowrap <?= $cat_filter == $cat['category'] ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' ?>">
                    <?= $cat['category'] ?>
                </a>
            <?php endwhile; ?>
        </div>
    </header>

    <main class="p-6">
        <?php if($cat_filter): ?>
            <p class="text-slate-400 text-xs mb-4 uppercase font-bold tracking-widest">หมวดหมู่: <?= $cat_filter ?></p>
        <?php endif; ?>

        <?php if(mysqli_num_rows($books) == 0): ?>
            <div class="text-center py-20">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <p class="text-slate-400 italic">ไม่พบหนังสือในหมวดนี้</p>
                <a href="home.php" class="text-indigo-600 text-sm font-bold mt-2 inline-block">ดูหนังสือทั้งหมด</a>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4">
            <?php while($row = mysqli_fetch_assoc($books)): ?>
                <div class="bg-white rounded-[2rem] shadow-sm overflow-hidden flex flex-col border border-slate-100 group">
                    <div class="relative h-44 overflow-hidden">
                        <img src="<?= $row['image_url'] ?>" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-3 right-3">
                             <span class="text-[10px] px-2 py-1 rounded-lg font-bold uppercase shadow-sm <?= $row['status'] == 'available' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' ?>">
                                <?= $row['status'] == 'available' ? 'ว่าง' : 'ถูกยืม' ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-bold text-sm text-slate-800 line-clamp-1 mb-1"><?= $row['title'] ?></h3>
                        <p class="text-[10px] text-slate-400 mb-4"><?= $row['author'] ?></p>
                        
                        <div class="mt-auto">
                            <?php if($row['status'] == 'available'): ?>
                                <a href="?borrow=<?= $row['id'] ?><?= $cat_filter ? '&cat='.urlencode($cat_filter) : '' ?>" class="block w-full bg-indigo-600 text-white text-center py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition-all">ยืมหนังสือ</a>
                            <?php else: ?>
                                <button disabled class="block w-full bg-slate-100 text-slate-400 py-2.5 rounded-xl text-xs font-bold cursor-not-allowed">ไม่ว่างในขณะนี้</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <nav class="fixed bottom-6 left-6 right-6 bg-white/80 backdrop-blur-md border border-slate-100 shadow-2xl rounded-3xl p-3 flex justify-around items-center z-50">
        <a href="home.php" class="flex flex-col items-center gap-1 group">
            <div class="p-2 rounded-xl group-hover:bg-indigo-50 <?= $cat_filter == '' && basename($_SERVER['PHP_SELF']) == 'home.php' ? 'text-indigo-600 bg-indigo-50' : 'text-slate-400' ?> transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <span class="text-[10px] font-bold <?= $cat_filter == '' && basename($_SERVER['PHP_SELF']) == 'home.php' ? 'text-indigo-600' : 'text-slate-400' ?>">ห้องสมุด</span>
        </a>
        <a href="history.php" class="flex flex-col items-center gap-1 group text-slate-400">
            <div class="p-2 rounded-xl group-hover:bg-indigo-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-[10px] font-bold">ประวัติ</span>
        </a>
        <a href="logout.php" class="flex flex-col items-center gap-1 group text-rose-400">
            <div class="p-2 rounded-xl group-hover:bg-rose-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <span class="text-[10px] font-bold">ออก</span>
        </a>
    </nav>
</body>
</html>
