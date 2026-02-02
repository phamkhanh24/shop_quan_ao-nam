<?php
if (!isset($_SESSION) && session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/cart-helper.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhóm 6 - Thời trang nam cao cấp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Top bar đỏ - Sale -->
<div class="top-bar" id="top-bar">
    <div class="top-bar-inner">
        <span class="top-bar-left">Sale SĂN SÓM TẾT HỜI LỚN</span>
        <span class="top-bar-center">
            Hotline mua hàng: <strong>0949207116</strong> (8:30-21:30, Tất cả các ngày) &nbsp;|&nbsp;
            Địa chỉ: Hà Nội &nbsp;|&nbsp;
            <a href="#" class="top-bar-link">Liên hệ</a>
        </span>
        <span class="top-bar-right">
            SALE UP TO 50% ALL ITEMS
            <button type="button" class="top-bar-icon" aria-label="Thông báo"><i class="fas fa-bell"></i><span class="top-bar-badge">0</span></button>
            <button type="button" class="top-bar-close" onclick="document.getElementById('top-bar').style.display='none'" aria-label="Đóng">&times;</button>
        </span>
    </div>
</div>

<!-- Main nav trắng -->
<header class="main-header">
    <div class="header-container">
        <a href="index.php" class="logo">
            <span class="logo-mark"></span>
            <span class="logo-text">Nhóm 6</span>
        </a>
        <nav class="nav-links">
            <a href="index.php">Sản phẩm mới</a>
            <a href="index.php#products">Danh mục sale</a>
            
            <div class="dropdown">
                <a href="index.php?cat=ao">Áo nam</a>
                <div class="dropdown-content">
                    <a href="index.php?cat=Áo thun">Áo thun</a>
                    <a href="index.php?cat=Áo sơ mi">Áo sơ mi</a>
                    <a href="index.php?cat=Áo polo">Áo Polo</a>
                    <a href="index.php?cat=Áo khoác">Áo khoác</a>
                    <a href="index.php?cat=Áo">Tất cả áo</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="index.php?cat=quan">Quần nam</a>
                <div class="dropdown-content">
                    <a href="index.php?q=Quần tây">Quần tây</a>
                    <a href="index.php?q=Quần Jeans">Quần Jeans</a>
                    <a href="index.php?q=Quần Cargo">Quần Cargo</a>
                    <a href="index.php?q=Quần Short">Quần Short</a>
                    <a href="index.php?cat=Quần">Tất cả quần</a>
                </div>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <!-- <a href="order-history.php">Lịch sử đơn hàng</a> -->
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <!-- <a href="admin/index.php">Trang quản trị</a> -->
            <?php endif; ?>
        </nav>
        <div class="header-actions">
            <form class="header-search-form" action="index.php" method="GET">
                <input type="text" name="q" placeholder="Tìm kiếm..." class="header-search-input" autocomplete="off">
                <button type="submit" class="header-search-btn" title="Tìm kiếm"><i class="fas fa-search"></i></button>
            </form>
            <?php if(isset($_SESSION['user'])): ?>
                <div class="dropdown">
                    <a href="#" class="header-icon" title="Tài khoản">
                        <i class="fas fa-user"></i>
                        <span style="font-size: 0.9rem; margin-left: 5px; font-weight: 600;"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                    </a>
                    <div class="dropdown-content" style="right: 0; left: auto; min-width: 180px;">
                        <a href="order-history.php"><i class="fas fa-history"></i> Lịch sử đơn hàng</a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="admin/index.php"><i class="fas fa-cog"></i> Trang quản trị</a>
                        <?php endif; ?>
                        <a href="logout.php" style="color: var(--red); border-top: 1px solid #eee;"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="header-icon" title="Đăng nhập"><i class="fas fa-user"></i></a>
                <a href="register.php" class="header-register">Đăng ký</a>
            <?php endif; ?>
            <a href="cart.php" class="header-icon cart-icon" title="Giỏ hàng">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count"><?php echo cart_total_items(); ?></span>
            </a>
        </div>
    </div>
</header>
