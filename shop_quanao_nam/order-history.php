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

$user = $_SESSION['user'];
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE username = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>

<div class="container">
    <h1 class="page-title"><i class="fas fa-history"></i> Lịch sử đơn hàng</h1>

    <?php if (mysqli_num_rows($orders) === 0): ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h2>Chưa có đơn hàng</h2>
            <p><a href="index.php">Mua sắm ngay</a></p>
        </div>
    <?php else: ?>
        <div class="order-list">
            <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                <div class="order-card">
                    <div class="order-row">
                        <div>
                            <strong>#<?php echo $o['id']; ?></strong>
                            <span class="order-date"><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></span>
                        </div>
                        <div class="order-meta">
                            <span class="order-total"><?php echo number_format($o['total'], 0, ',', '.'); ?> ₫</span>
                            <span class="order-pay"><?php echo ($o['payment_method'] ?? 'cod') === 'bank' ? 'Chuyển khoản' : 'COD'; ?></span>
                            <span class="order-status"><?php echo htmlspecialchars($o['status']); ?></span>
                        </div>
                    </div>
                    <div class="order-actions">
                        <a href="invoice.php?id=<?php echo $o['id']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include "footer.php"; ?>
