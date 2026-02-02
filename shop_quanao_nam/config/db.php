<?php
$servername = 'localhost';
$username   = 'root';
$password   = '';
$dbname     = 'shop_quanao_nam';

$conn = null;
$needInstall = false;

try {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        $err = (string) mysqli_connect_error();
        $code = mysqli_connect_errno();
        if ($code === 1049 || stripos($err, 'Unknown database') !== false || stripos($err, 'không xác định') !== false) {
            $needInstall = true;
        }
    }
} catch (mysqli_sql_exception $e) {
    $msg = $e->getMessage();
    if (stripos($msg, 'Unknown database') !== false || stripos($msg, 'không xác định') !== false) {
        $needInstall = true;
    } else {
        die('Kết nối Database thất bại. Vui lòng bật MySQL trong XAMPP.');
    }
}

if ($needInstall) {
    if (!headers_sent()) {
        header('Location: install.php');
        exit;
    }
    echo '<script>window.location.href="install.php";</script>';
    exit;
}

if (!$conn) {
    die('Kết nối Database thất bại. Vui lòng bật MySQL trong XAMPP.');
}

mysqli_set_charset($conn, 'utf8mb4');

@mysqli_query($conn, "ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod'");
@mysqli_query($conn, "ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
