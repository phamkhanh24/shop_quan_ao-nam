<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";
include "header.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($result);

if (!$p) {
    echo "<div class='container'><p class='error'>Sản phẩm không tồn tại!</p></div>";
    include "footer.php";
    exit;
}
?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a> / 
        <span><?php echo htmlspecialchars($p['name']); ?></span>
    </div>

    <div class="product-detail">
        <div class="product-image-large">
            <img src="assets/images/<?php echo htmlspecialchars($p['image']); ?>" 
                 alt="<?php echo htmlspecialchars($p['name']); ?>"
                 onerror="this.src='assets/images/ao1.jpg'">
        </div>
        <div class="product-detail-info">
            <h1><?php echo htmlspecialchars($p['name']); ?></h1>
            <?php if (!empty($p['category'])): ?>
                <span class="product-category-badge"><?php echo htmlspecialchars($p['category']); ?></span>
            <?php endif; ?>
            <div class="product-price-large">
                <?php echo number_format($p['price'], 0, ',', '.'); ?> ₫
            </div>
            <?php if (!empty($p['description'])): ?>
                <div class="product-description">
                    <h3>Mô tả sản phẩm</h3>
                    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                </div>
            <?php endif; ?>
            <?php if (isset($p['stock']) && $p['stock'] > 0): ?>
                <p class="stock-info"><i class="fas fa-check-circle"></i> Còn hàng (<?php echo $p['stock']; ?> sản phẩm)</p>
            <?php else: ?>
                <p class="stock-info out-of-stock"><i class="fas fa-times-circle"></i> Hết hàng</p>
            <?php endif; ?>
            <div class="add-to-cart-form">
                <form method="POST" action="cart.php" class="product-actions">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" class="btn btn-primary btn-large" name="add_to_cart">
                        <i class="fas fa-bag-shopping"></i> Thêm vào giỏ hàng
                    </button>
                </form>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
