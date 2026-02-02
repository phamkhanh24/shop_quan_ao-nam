<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "config/db.php";
include "cart-helper.php";
include "header.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$adminBack = 'order-history.php';
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') $adminBack = 'admin/orders.php';
if ($id <= 0) {
    header("Location: " . $adminBack);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$order) {
    header("Location: " . $adminBack);
    exit;
}

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
if (!$isAdmin && (!isset($_SESSION['user']) || $order['username'] !== $_SESSION['user'])) {
    header("Location: " . (isset($_SESSION['user']) ? "order-history.php" : "login.php"));
    exit;
}

$stmt2 = mysqli_prepare($conn, "SELECT oi.*, p.name as product_name, p.image FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
mysqli_stmt_bind_param($stmt2, "i", $id);
mysqli_stmt_execute($stmt2);
$items = mysqli_stmt_get_result($stmt2);

$pay = $order['payment_method'] ?? 'cod';
// $qr_data = "MB|SHOP QUAN AO NAM|0949207116|" . $id . "|" . (int) $order['total'];
$qr_url = "assets/images/qr.jpg";
?>

<div class="container">
    <h1 class="page-title"><i class="fas fa-file-invoice"></i> Hóa đơn #<?php echo $id; ?></h1>

    <div class="invoice-paper">
        <div class="invoice-head">
            <h2>Nhóm 6</h2>
            <p>Hóa đơn / Order</p>
        </div>
        <div class="invoice-meta">
            <p><strong>Mã đơn:</strong> #<?php echo $id; ?></p>
            <p><strong>Ngày:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone'] ?? '-'); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($order['shipping_address'] ?? '-')); ?></p>
            <p><strong>Thanh toán:</strong> <?php echo $pay === 'bank' ? 'Chuyển khoản ngân hàng' : 'Tiền khi nhận hàng (COD)'; ?></p>
        </div>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($items)): ?>
                <tr>
                    <td><img src="assets/images/<?php echo htmlspecialchars($r['image'] ?? 'ao1.jpg'); ?>" alt="" class="invoice-thumb" onerror="this.src='assets/images/ao1.jpg'"></td>
                    <td><?php echo htmlspecialchars($r['product_name']); ?></td>
                    <td><?php echo number_format($r['price'], 0, ',', '.'); ?> ₫</td>
                    <td><?php echo $r['quantity']; ?></td>
                    <td><?php echo number_format($r['price'] * $r['quantity'], 0, ',', '.'); ?> ₫</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <div class="invoice-total">
            <strong>Tổng cộng: <?php echo number_format($order['total'], 0, ',', '.'); ?> ₫</strong>
        </div>
        <?php if ($pay === 'bank'): ?>
        <div class="invoice-qr">
            <p><strong>QR thanh toán</strong></p>
            <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="QR">
            <p>MB Bank 0949207116 | Nội dung: <?php echo $id; ?></p>
        </div>
        <?php endif; ?>
        <div class="invoice-actions">
            <?php if ($isAdmin): ?>
                <a href="admin/orders.php?view=<?php echo $id; ?>" class="btn btn-primary"><i class="fas fa-cog"></i> Về quản trị</a>
            <?php endif; ?>
            <a href="<?php echo $isAdmin ? 'admin/orders.php' : 'order-history.php'; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> <?php echo $isAdmin ? 'Danh sách đơn' : 'Lịch sử đơn hàng'; ?></a>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
