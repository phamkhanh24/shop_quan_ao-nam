<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
@ini_set('display_errors', '0');

include "config/db.php";
include "header.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$where = [];
$params = [];
$types = '';

if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(name LIKE ? OR category LIKE ? OR description LIKE ?)';
    $params = array_merge($params, [$like, $like, $like]);
    $types .= 'sss';
}
if ($cat !== '') {
    $like = '%' . $cat . '%';
    $where[] = 'category LIKE ?';
    $params[] = $like;
    $types .= 's';
}

$sql = "SELECT * FROM products";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY created_at DESC";

if (count($params) > 0) {
    $stmt = mysqli_prepare($conn, $sql);
    $refs = [&$types];
    foreach ($params as $k => $v) $refs[] = &$params[$k];
    call_user_func_array([$stmt, 'bind_param'], $refs);
    mysqli_stmt_execute($stmt);
    $products = mysqli_stmt_get_result($stmt);
} else {
    $products = @mysqli_query($conn, $sql);
}

if (!$products) {
    $err = mysqli_error($conn);
    if (stripos($err, "doesn't exist") !== false || stripos($err, "không tồn tại") !== false) {
        if (!headers_sent()) { header('Location: install.php'); exit; }
    }
    die("Lỗi tải sản phẩm. <a href='install.php'>Chạy cài đặt</a>.");
}
$installed = isset($_GET['installed']);
$total = mysqli_num_rows($products);
?>

<div class="page-wrap">
    <?php if ($installed): ?>
        <div class="container"><div class="alert alert-success"><i class="fas fa-check-circle"></i> Cài đặt thành công. Bạn có thể bắt đầu mua sắm.</div></div>
    <?php endif; ?>

    <!-- Hero banner vàng-cam -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-inner">
            <div class="hero-left">
                <span class="hero-label">Nhóm 6</span>
                <h1 class="hero-title">Sale SĂN SÓM Tết HỜI LỚN</h1>
                <a href="#products" class="btn-hero">Mua ngay</a>
            </div>
            <div class="hero-right">
                <span class="hero-upto">SALE UP TO</span>
                <span class="hero-percent">50%</span>
            </div>
        </div>
    </section>

    <div class="container" id="products">
        <div class="section-head">
            <h2 class="section-title">Sản phẩm</h2>
            <p class="section-sub"><?php echo $total; ?> sản phẩm</p>
        </div>

        <?php if ($total > 0): ?>
            <div class="products">
                <?php while ($p = mysqli_fetch_assoc($products)): ?>
                    <article class="product-card">
                        <a href="product.php?id=<?php echo $p['id']; ?>" class="product-link">
                            <div class="product-image">
                                <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($p['name']); ?>"
                                     loading="lazy"
                                     onerror="this.src='assets/images/ao1.jpg'">
                                <div class="product-overlay">
                                    <span class="overlay-btn">Xem chi tiết</span>
                                </div>
                            </div>
                            <div class="product-info">
                                <?php if (!empty($p['category'])): ?>
                                    <span class="product-category"><?php echo htmlspecialchars($p['category']); ?></span>
                                <?php endif; ?>
                                <h3 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                                <p class="product-price"><?php echo number_format($p['price'], 0, ',', '.'); ?> ₫</p>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h2>Không tìm thấy sản phẩm</h2>
                <p>Thử từ khóa khác hoặc <a href="index.php">xem tất cả</a>.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "footer.php"; ?>
