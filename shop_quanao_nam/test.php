<?php
// File test đơn giản
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test Website</h1>";

// Test MySQL
echo "<h2>1. Test MySQL</h2>";
$link = @mysqli_connect('localhost', 'root', '');
if ($link) {
    echo "✓ MySQL đang chạy<br>";
    mysqli_close($link);
} else {
    echo "✗ MySQL không chạy: " . mysqli_connect_error() . "<br>";
    echo "→ Vui lòng bật MySQL trong XAMPP<br>";
}

// Test Database
echo "<h2>2. Test Database</h2>";
$conn = @mysqli_connect('localhost', 'root', '', 'shop_quanao_nam');
if ($conn) {
    echo "✓ Database 'shop_quanao_nam' tồn tại<br>";
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        echo "✓ Có " . $row['count'] . " sản phẩm trong database<br>";
    }
    mysqli_close($conn);
} else {
    $err = mysqli_connect_error();
    $code = mysqli_connect_errno();
    if ($code === 1049) {
        echo "✗ Database chưa tồn tại<br>";
        echo "→ <a href='install.php'>Click để cài đặt tự động</a><br>";
    } else {
        echo "✗ Lỗi: " . $err . "<br>";
    }
}

// Test Files
echo "<h2>3. Test Files</h2>";
$files = [
    'config/db.php' => 'Cấu hình DB',
    'header.php' => 'Header',
    'footer.php' => 'Footer',
    'index.php' => 'Trang chủ',
    'install.php' => 'Cài đặt'
];
foreach ($files as $file => $desc) {
    if (file_exists($file)) {
        echo "✓ $desc ($file)<br>";
    } else {
        echo "✗ $desc ($file) - KHÔNG TỒN TẠI<br>";
    }
}

// Test Session
echo "<h2>4. Test Session</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test'] = 'ok';
echo "✓ Session hoạt động<br>";

echo "<hr>";
echo "<a href='index.php'>→ Vào trang chủ</a> | ";
echo "<a href='install.php'>→ Cài đặt database</a>";
?>
