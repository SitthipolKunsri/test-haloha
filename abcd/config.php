
<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // ค่าเริ่มต้นของ XAMPP คือว่าง
$db   = 'library_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();
?>
