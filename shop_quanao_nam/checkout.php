<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";
include "cart-helper.php";
include "header.php";

$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cod';
if (!in_array($payment_method, ['cod', 'bank'], true)) $payment_method = 'cod';

// Trang đặt hàng thành công
if (isset($_GET['success'], $_GET['order_id'])) {
    $order_id = (int) $_GET['order_id'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($res);
    if ($order) {
        $pay = $order['payment_method'] ?? 'cod';
        // $qr_data = "MB|NHOM 6|0949207116|" . $order_id . "|" . (int) $order['total'];
        // Sử dụng ảnh QR tĩnh
        $qr_url = "assets/images/qr.jpg";
        ?>
        <div class="container">
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <h2>Đặt hàng thành công</h2>
                <p>Cảm ơn bạn đã mua sắm tại Shop Quần Áo Nam.</p>
                <div class="order-info">
                    <p><strong>Mã đơn hàng:</strong> #<?php echo $order_id; ?></p>
                    <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total'], 0, ',', '.'); ?> ₫</p>
                    <p><strong>Thanh toán:</strong> <?php echo $pay === 'bank' ? 'Chuyển khoản ngân hàng' : 'Tiền khi nhận hàng (COD)'; ?></p>
                    <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                </div>
                <?php if ($pay === 'bank'): ?>
                <div class="qr-box">
                    <p class="qr-title">Quét mã QR chuyển khoản (tượng trưng)</p>
                    <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="QR thanh toán" class="qr-img">
                    <p class="qr-desc">MB Bank 19001234 - NHOM 6<br>Nội dung: <?php echo $order_id; ?></p>
                </div>
                <?php endif; ?>
                <div class="success-actions">
                    <a href="order-history.php" class="btn btn-primary"><i class="fas fa-history"></i> Lịch sử đơn hàng</a>
                    <a href="invoice.php?id=<?php echo $order_id; ?>" class="btn btn-secondary"><i class="fas fa-file-invoice"></i> Xem hóa đơn</a>
                    <a href="index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Về trang chủ</a>
                </div>
            </div>
        </div>
        <?php
        include "footer.php";
        exit;
    }
}

if (!isset($_SESSION['user'])) {
    echo "<div class='container'><div class='alert alert-warning'>Vui lòng <a href='login.php'>đăng nhập</a> để thanh toán.</div></div>";
    include "footer.php";
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<div class='container'><div class='alert alert-warning'>Giỏ hàng trống.</div></div>";
    include "footer.php";
    exit;
}

$error = null;

if (isset($_POST['place_order'])) {
    $username = $_SESSION['user'];
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
    $address = isset($_POST['address']) ? mysqli_real_escape_string($conn, trim($_POST['address'])) : '';
    $pay = isset($_POST['payment_method']) && $_POST['payment_method'] === 'bank' ? 'bank' : 'cod';

    $total = 0;
    foreach ($cart as $id => $qty) {
        $id = (int) $id;
        if ($id <= 0 || $qty <= 0) continue;
        $stmt = mysqli_prepare($conn, "SELECT price FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $r = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($r);
        if ($row) $total += $row['price'] * $qty;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO orders (username, total, shipping_address, phone, status, payment_method) VALUES (?, ?, ?, ?, 'pending', ?)");
    mysqli_stmt_bind_param($stmt, "sdsss", $username, $total, $address, $phone, $pay);

    if (mysqli_stmt_execute($stmt)) {
        $order_id = (int) mysqli_insert_id($conn);
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            if ($id <= 0 || $qty <= 0) continue;
            $stmt2 = mysqli_prepare($conn, "SELECT price FROM products WHERE id = ?");
            mysqli_stmt_bind_param($stmt2, "i", $id);
            mysqli_stmt_execute($stmt2);
            $r2 = mysqli_stmt_get_result($stmt2);
            $row2 = mysqli_fetch_assoc($r2);
            if ($row2) {
                $stmt3 = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt3, "iiid", $order_id, $id, $qty, $row2['price']);
                mysqli_stmt_execute($stmt3);
            }
        }
        unset($_SESSION['cart']);
        header("Location: checkout.php?success=1&order_id=" . $order_id);
        exit;
    }
    $error = "Lỗi khi đặt hàng: " . mysqli_error($conn);
}

$total = 0;
foreach ($cart as $id => $qty) {
    $id = (int) $id;
    if ($id <= 0 || $qty <= 0) continue;
    $stmt = mysqli_prepare($conn, "SELECT price FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $r = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($r);
    if ($row) $total += $row['price'] * $qty;
}
?>

<div class="container">
    <h1 class="page-title"><i class="fas fa-credit-card"></i> Thanh toán</h1>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="checkout-wrapper">
        <div class="checkout-form">
            <h2>Thông tin giao hàng</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Họ và tên *</label>
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Số điện thoại *</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Địa chỉ giao hàng *</label>
                    <textarea name="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Phương thức thanh toán *</label>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" <?php echo $payment_method === 'cod' ? 'checked' : ''; ?>>
                            <span>Tiền khi nhận hàng (COD)</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank" <?php echo $payment_method === 'bank' ? 'checked' : ''; ?>>
                            <span>Chuyển khoản ngân hàng</span>
                        </label>
                    </div>
                </div>
                <button type="submit" name="place_order" class="btn btn-primary btn-large"><i class="fas fa-check"></i> Xác nhận đặt hàng</button>
            </form>
        </div>
        <div class="checkout-summary">
            <h2>Tóm tắt đơn hàng</h2>
            <div class="summary-row"><span>Tạm tính:</span><span><?php echo number_format($total, 0, ',', '.'); ?> ₫</span></div>
            <div class="summary-row"><span>Phí vận chuyển:</span><span>Miễn phí</span></div>
            <div class="summary-row total"><span>Tổng cộng:</span><span><?php echo number_format($total, 0, ',', '.'); ?> ₫</span></div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
