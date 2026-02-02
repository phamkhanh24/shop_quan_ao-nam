<?php
require_once __DIR__ . '/auth.php';
include __DIR__ . '/header.php';

$res = mysqli_query($conn, "SELECT COUNT(*) as n FROM orders");
$totalOrders = (int) (mysqli_fetch_assoc($res)['n'] ?? 0);

$res = mysqli_query($conn, "SELECT COUNT(*) as n FROM products");
$totalProducts = (int) (mysqli_fetch_assoc($res)['n'] ?? 0);

$res = mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) as s FROM orders");
$totalRevenue = (float) (mysqli_fetch_assoc($res)['s'] ?? 0);

$recent = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
?>

<div class="admin-top">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <div class="admin-actions">
        <a href="../index.php" class="btn btn-secondary"><i class="fas fa-external-link-alt"></i> Về trang chủ</a>
    </div>
</div>

<div class="admin-stats">
    <div class="admin-stat-card">
        <i class="fas fa-shopping-cart"></i>
        <div>
            <span class="admin-stat-value"><?php echo $totalOrders; ?></span>
            <span class="admin-stat-label">Đơn hàng</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-box"></i>
        <div>
            <span class="admin-stat-value"><?php echo $totalProducts; ?></span>
            <span class="admin-stat-label">Sản phẩm</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <i class="fas fa-coins"></i>
        <div>
            <span class="admin-stat-value"><?php echo number_format($totalRevenue, 0, ',', '.'); ?> ₫</span>
            <span class="admin-stat-label">Doanh thu</span>
        </div>
    </div>
</div>

<div class="admin-section">
    <h2><i class="fas fa-file-invoice"></i> Đơn hàng gần đây</h2>
    <?php if (mysqli_num_rows($recent) === 0): ?>
        <p class="admin-muted">Chưa có đơn hàng nào.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Khách</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Ngày</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($o = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td><?php echo htmlspecialchars($o['username'] ?? '-'); ?></td>
                        <td><?php echo number_format($o['total'], 0, ',', '.'); ?> ₫</td>
                        <td><?php echo ($o['payment_method'] ?? 'cod') === 'bank' ? 'Chuyển khoản' : 'COD'; ?></td>
                        <td><span class="admin-badge admin-badge-<?php echo preg_replace('/[^a-z]/', '', strtolower($o['status'])); ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                        <td>
                            <a href="../invoice.php?id=<?php echo $o['id']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
                            <a href="orders.php?view=<?php echo $o['id']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <p class="admin-muted" style="margin-top:12px;"><a href="orders.php">Xem tất cả đơn hàng →</a></p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
