<?php
// File test để kiểm tra lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP đang chạy: " . phpversion() . "<br>";
echo "Kiểm tra kết nối MySQL...<br>";

$link = @mysqli_connect('localhost', 'root', '');
if ($link) {
    echo "✓ Kết nối MySQL thành công<br>";
    mysqli_close($link);
} else {
    echo "✗ Không kết nối được MySQL: " . mysqli_connect_error() . "<br>";
}

echo "<br>Kiểm tra file...<br>";
$files = ['config/db.php', 'header.php', 'footer.php', 'index.php'];
foreach ($files as $f) {
    if (file_exists($f)) {
        echo "✓ $f tồn tại<br>";
    } else {
        echo "✗ $f KHÔNG tồn tại<br>";
    }
}

echo "<br>Kiểm tra session...<br>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test'] = 'ok';
echo "✓ Session hoạt động: " . $_SESSION['test'] . "<br>";

echo "<br><a href='index.php'>Về trang chủ</a> | <a href='install.php'>Chạy cài đặt</a>";
?>
