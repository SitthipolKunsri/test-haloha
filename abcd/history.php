
<?php 
require 'config.php'; 
if (!isset($_SESSION['user_id'])) header("Location: index.php");

$user_id = $_SESSION['user_id'];

// จัดการการคืน
if (isset($_GET['return'])) {
    $record_id = $_GET['return'];
    
    // ดึงข้อมูล book_id มาก่อน
    $res = mysqli_query($conn, "SELECT book_id FROM borrow_records WHERE id = $record_id");
    $rec = mysqli_fetch_assoc($res);
    $book_id = $rec['book_id'];
    
    mysqli_query($conn, "UPDATE borrow_records SET status = 'returned', return_date = NOW() WHERE id = $record_id");
    mysqli_query($conn, "UPDATE books SET status = 'available' WHERE id = $book_id");
    echo "<script>alert('คืนหนังสือเรียบร้อย!'); window.location='history.php';</script>";
}

$history = mysqli_query($conn, "SELECT r.*, b.title, b.image_url FROM borrow_records r JOIN books b ON r.book_id = b.id WHERE r.user_id = $user_id ORDER BY r.borrow_date DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการยืม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-slate-50 pb-20">
    <header class="p-6 bg-white shadow-sm sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-slate-800">หนังสือของฉัน</h1>
        <p class="text-slate-500 text-sm">ประวัติการยืมและการคืน</p>
    </header>

    <main class="p-6 space-y-4">
        <?php if(mysqli_num_rows($history) == 0): ?>
            <div class="text-center py-20 text-slate-400 italic">ยังไม่มีประวัติการยืม</div>
        <?php endif; ?>

        <?php while($row = mysqli_fetch_assoc($history)): ?>
            <div class="bg-white p-4 rounded-2xl shadow-sm flex gap-4 border border-slate-100">
                <img src="<?= $row['image_url'] ?>" class="w-16 h-24 object-cover rounded-lg">
                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800"><?= $row['title'] ?></h3>
                        <p class="text-[10px] text-slate-400">ยืมเมื่อ: <?= date('d M Y', strtotime($row['borrow_date'])) ?></p>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase <?= $row['status'] == 'active' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-400' ?>">
                            <?= $row['status'] == 'active' ? 'กำลังยืม' : 'คืนแล้ว' ?>
                        </span>
                        <?php if($row['status'] == 'active'): ?>
                            <a href="?return=<?= $row['id'] ?>" class="text-xs font-bold text-indigo-600 underline">กดคืนหนังสือ</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 flex justify-around items-center">
        <a href="home.php" class="text-slate-400 flex flex-col items-center">
            <span class="text-xs">รายการหนังสือ</span>
        </a>
        <a href="history.php" class="text-indigo-600 flex flex-col items-center">
            <span class="text-xs">ประวัติ/คืน</span>
        </a>
        <a href="logout.php" class="text-rose-400 flex flex-col items-center">
            <span class="text-xs">ออกระบบ</span>
        </a>
    </nav>
</body>
</html>
