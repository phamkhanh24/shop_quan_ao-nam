<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";
include "cart-helper.php";
include "header.php";

// Thêm vào giỏ
if (isset($_POST['add_to_cart']) && isset($_POST['product_id'])) {
    $id = (int) $_POST['product_id'];
    if ($id > 0) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    header("Location: " . (isset($_POST['redirect']) ? $_POST['redirect'] : "cart.php"));
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update_qty']) && isset($_POST['product_id'])) {
    $id = (int) $_POST['product_id'];
    $qty = (int) ($_POST['quantity'] ?? 0);
    if ($id > 0) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// Xóa một sản phẩm
if (isset($_GET['remove'])) {
    $id = (int) $_GET['remove'];
    if ($id > 0) unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

$cart_counts = $_SESSION['cart'];
$total = 0;
$cart_items = [];

foreach ($cart_counts as $id => $qty) {
    $id = (int) $id;
    if ($id <= 0 || $qty <= 0) continue;
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $p = mysqli_fetch_assoc($res);
    if ($p) {
        $p['quantity'] = $qty;
        $p['subtotal'] = $p['price'] * $qty;
        $cart_items[] = $p;
        $total += $p['subtotal'];
    }
}
?>

<div class="container">
    <h1 class="page-title"><i class="fas fa-bag-shopping"></i> Giỏ hàng của bạn</h1>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-bag-shopping"></i>
            <h2>Giỏ hàng của bạn đang trống</h2>
            <p>Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm!</p>
            <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="cart-wrapper">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item-card">
                        <div class="cart-item-image">
                            <img src="assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="" onerror="this.src='assets/images/ao1.jpg'">
                        </div>
                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="cart-item-price"><?php echo number_format($item['price'], 0, ',', '.'); ?> ₫</p>
                            <div class="cart-qty-wrap">
                                <form method="POST" class="cart-qty-form">
                                    <input type="hidden" name="update_qty" value="1">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="quantity" value="<?php echo max(1, $item['quantity'] - 1); ?>" class="qty-btn qty-minus" title="Giảm">−</button>
                                    <span class="qty-num"><?php echo $item['quantity']; ?></span>
                                    <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>" class="qty-btn qty-plus" title="Tăng">+</button>
                                </form>
                            </div>
                        </div>
                        <div class="cart-item-actions">
                            <p class="cart-item-subtotal"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?> ₫</p>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn-remove" onclick="return confirm('Xóa sản phẩm này?');"><i class="fas fa-trash"></i> Xóa</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="cart-summary">
                <h3>Tóm tắt đơn hàng</h3>
                <div class="summary-row"><span>Tạm tính:</span><span><?php echo number_format($total, 0, ',', '.'); ?> ₫</span></div>
                <div class="summary-row"><span>Phí vận chuyển:</span><span>Miễn phí</span></div>
                <div class="summary-row total"><span>Tổng cộng:</span><span><?php echo number_format($total, 0, ',', '.'); ?> ₫</span></div>
                <a href="checkout.php" class="btn btn-primary btn-large btn-block"><i class="fas fa-credit-card"></i> Thanh toán</a>
                <a href="index.php" class="btn btn-secondary btn-block"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
