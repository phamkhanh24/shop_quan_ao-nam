<?php
/**
 * Cài đặt tự động: tạo database, bảng, dữ liệu mẫu.
 * Chạy khi database chưa tồn tại.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'shop_quanao_nam';

mysqli_report(MYSQLI_REPORT_OFF);
$link = @mysqli_connect($host, $user, $pass);
if (!$link) {
    die('Không kết nối được MySQL. Vui lòng bật MySQL trong XAMPP.');
}

// Tạo database
mysqli_query($link, "CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($link, $dbname);
mysqli_set_charset($link, 'utf8mb4');

// Tạo bảng
$sql = [
    "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        category VARCHAR(100),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        fullname VARCHAR(255),
        phone VARCHAR(20),
        address TEXT,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        username VARCHAR(100),
        total DECIMAL(10,2) NOT NULL,
        status VARCHAR(50) DEFAULT 'pending',
        payment_method VARCHAR(50) DEFAULT 'cod',
        shipping_address TEXT,
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT DEFAULT 1,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
];

foreach ($sql as $q) {
    if (!mysqli_query($link, $q)) {
        $error = mysqli_error($link);
        die('Lỗi SQL: ' . htmlspecialchars($error) . '<br>Query: ' . htmlspecialchars($q));
    }
}

// Chèn sản phẩm mẫu (dùng ao1.jpg, ao2.jpg)
mysqli_query($link, "DELETE FROM products");
$products = [
    ['Áo Sơ Mi Trắng Form Regular', 'Áo sơ mi trắng cotton cao cấp, form regular, dễ mặc mọi dịp.', 359000, 'ao1.jpg', 'Áo sơ mi', 50],
    ['Áo Thun Basic Đen', 'Áo thun cotton 100% thoáng mát, form oversize, dễ phối đồ.', 249000, 'ao2.jpg', 'Áo thun', 80],
    ['Quần Jean Slim Xanh Đậm', 'Quần jean slim fit, denim co giãn, bền đẹp.', 599000, 'ao1.jpg', 'Quần', 40],
    ['Áo Khoác Nỉ Nam', 'Áo khoác nỉ ấm áp, thiết kế unisex, phù hợp mùa đông.', 549000, 'ao2.jpg', 'Áo khoác', 25],
    ['Quần Tây Công Sở Đen', 'Quần tây vải kaiki, form slim, mặc đi làm.', 469000, 'ao1.jpg', 'Quần', 35],
    ['Áo Polo Cổ Bẻ Xanh Navy', 'Áo polo pique mềm, cổ bẻ, dễ kết hợp.', 329000, 'ao2.jpg', 'Áo polo', 60],
    ['Áo Sơ Mi Họa Tiết Nhẹ', 'Áo sơ mi nam họa tiết subtle, chất vải mát.', 379000, 'ao1.jpg', 'Áo sơ mi', 30],
    ['Áo Thun In Hình Basic', 'Áo thun cotton in hình, form regular, đa dạng.', 199000, 'ao2.jpg', 'Áo thun', 100],
    ['Quần Short Nam Vải Chino', 'Quần short chino nam, mát mẻ, dễ phối.', 299000, 'ao1.jpg', 'Quần', 45],
    ['Áo Hoodie Nỉ Trơn', 'Áo hoodie nỉ trơn, form rộng, ấm áp.', 429000, 'ao2.jpg', 'Áo khoác', 35],
    ['Quần Jogger Nam Thể Thao', 'Quần jogger co giãn, mặc thể thao hoặc đi chơi.', 349000, 'ao1.jpg', 'Quần', 55],
    ['Áo Sơ Mi Linen Mùa Hè', 'Áo sơ mi linen thoáng mát, phù hợp mùa hè.', 419000, 'ao2.jpg', 'Áo sơ mi', 28],
    ['Áo Thun Tank Top Nam', 'Áo ba lỗ nam thể thao, cotton thoáng.', 169000, 'ao1.jpg', 'Áo thun', 70],
    ['Áo Blazer Nam Vải Tweed', 'Áo blazer nam vải tweed, mặc công sở hoặc tiệc.', 899000, 'ao2.jpg', 'Áo khoác', 15],
    ['Quần Cargo Nam Đa Túi', 'Quần cargo đa túi, phong cách outdoor.', 459000, 'ao1.jpg', 'Quần', 40],
    ['Áo Polo Sọc Ngang', 'Áo polo sọc ngang, pique dày dặn.', 359000, 'ao2.jpg', 'Áo polo', 42],
    ['Áo Sơ Mi Oxford Xanh Than', 'Áo sơ mi oxford xanh than, classic.', 389000, 'ao1.jpg', 'Áo sơ mi', 38],
    ['Áo Thun Oversize Trắng', 'Áo thun oversize trắng, cotton chất lượng.', 229000, 'ao2.jpg', 'Áo thun', 65],
    ['Quần Tây Slim Xám', 'Quần tây slim xám, vải không nhăn.', 449000, 'ao1.jpg', 'Quần', 33],
    ['Áo Bomber Nam', 'Áo bomber nam vải nylon, form trẻ trung.', 649000, 'ao2.jpg', 'Áo khoác', 22],
    ['Áo Henley Cổ Bật', 'Áo henley cổ bật, cotton mềm.', 279000, 'ao1.jpg', 'Áo thun', 48],
    ['Quần Jeans Rách Basic', 'Quần jean rách nhẹ, form slim.', 529000, 'ao2.jpg', 'Quần', 36],
    ['Áo Cardigan Nam Len', 'Áo cardigan len mỏng, mặc thu đông.', 479000, 'ao1.jpg', 'Áo khoác', 20],
    ['Áo Sơ Mi Flannel Kẻ', 'Áo sơ mi flannel kẻ caro, ấm áp.', 399000, 'ao2.jpg', 'Áo sơ mi', 32],
];
$stmt = mysqli_prepare($link, "INSERT INTO products (name, description, price, image, category, stock) VALUES (?,?,?,?,?,?)");
if (!$stmt) {
    die('Lỗi prepare: ' . mysqli_error($link));
}
foreach ($products as $p) {
    if (!mysqli_stmt_bind_param($stmt, 'ssdssi', $p[0], $p[1], $p[2], $p[3], $p[4], $p[5])) {
        die('Lỗi bind_param: ' . mysqli_error($link));
    }
    if (!mysqli_stmt_execute($stmt)) {
        die('Lỗi execute: ' . mysqli_stmt_error($stmt));
    }
}
mysqli_stmt_close($stmt);

// Tạo tài khoản admin (admin / admin123)
$adminCheck = mysqli_query($link, "SELECT id FROM users WHERE username = 'admin'");
if ($adminCheck && mysqli_num_rows($adminCheck) === 0) {
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($link, "INSERT INTO users (username, email, password, fullname, role) VALUES ('admin', 'admin@shop.local', '" . mysqli_real_escape_string($link, $adminPass) . "', 'Administrator', 'admin')");
}

mysqli_close($link);

header('Location: index.php?installed=1');
exit;
