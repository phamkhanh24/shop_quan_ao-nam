<?php
require_once __DIR__ . '/auth.php';
include __DIR__ . '/header.php';

$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
$viewId = isset($_GET['view']) ? (int) $_GET['view'] : 0;

// Cập nhật trạng thái đơn
if (isset($_POST['update_status']) && isset($_POST['order_id'])) {
    $oid = (int) $_POST['order_id'];
    $st = mysqli_real_escape_string($conn, trim($_POST['status'] ?? ''));
    if (in_array($st, ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'], true)) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $st, $oid);
        mysqli_stmt_execute($stmt);
        $viewId = $oid;
    }
}

// Xem chi tiết một đơn
if ($viewId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $viewId);
    mysqli_stmt_execute($stmt);
    $ord = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$ord) {
        $viewId = 0;
    }
}

if ($viewId > 0 && $ord) {
    $stmt2 = mysqli_prepare($conn, "SELECT oi.*, p.name as product_name, p.image FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $viewId);
    mysqli_stmt_execute($stmt2);
    $items = mysqli_stmt_get_result($stmt2);
    ?>
    <div class="admin-top">
        <h1><i class="fas fa-file-invoice"></i> Đơn hàng #<?php echo $viewId; ?></h1>
        <div class="admin-actions">
            <a href="orders.php<?php echo $statusFilter ? '?status=' . urlencode($statusFilter) : ''; ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Danh sách</a>
            <a href="../invoice.php?id=<?php echo $viewId; ?>" class="btn btn-primary" target="_blank"><i class="fas fa-file-invoice"></i> Xem hóa đơn</a>
        </div>
    </div>

    <div class="admin-section">
        <div class="admin-order-meta">
            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($ord['username'] ?? '-'); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($ord['phone'] ?? '-'); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($ord['shipping_address'] ?? '-')); ?></p>
            <p><strong>Thanh toán:</strong> <?php echo ($ord['payment_method'] ?? 'cod') === 'bank' ? 'Chuyển khoản' : 'COD'; ?></p>
            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($ord['created_at'])); ?></p>
        </div>

        <form method="POST" class="admin-status-form">
            <input type="hidden" name="update_status" value="1">
            <input type="hidden" name="order_id" value="<?php echo $viewId; ?>">
            <label>Trạng thái:</label>
            <select name="status">
                <option value="pending" <?php echo ($ord['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                <option value="confirmed" <?php echo ($ord['status'] ?? '') === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                <option value="shipping" <?php echo ($ord['status'] ?? '') === 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
                <option value="delivered" <?php echo ($ord['status'] ?? '') === 'delivered' ? 'selected' : ''; ?>>Đã giao</option>
                <option value="cancelled" <?php echo ($ord['status'] ?? '') === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Cập nhật</button>
        </form>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>SP</th>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>SL</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($items)): ?>
                <tr>
                    <td><img src="../assets/images/<?php echo htmlspecialchars($r['image'] ?? 'ao1.jpg'); ?>" alt="" class="admin-thumb" onerror="this.src='../assets/images/ao1.jpg'"></td>
                    <td><?php echo htmlspecialchars($r['product_name']); ?></td>
                    <td><?php echo number_format($r['price'], 0, ',', '.'); ?> ₫</td>
                    <td><?php echo $r['quantity']; ?></td>
                    <td><?php echo number_format($r['price'] * $r['quantity'], 0, ',', '.'); ?> ₫</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <p class="admin-order-total"><strong>Tổng cộng: <?php echo number_format($ord['total'], 0, ',', '.'); ?> ₫</strong></p>
    </div>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

// Danh sách đơn hàng
$sql = "SELECT * FROM orders";
$params = [];
$types = '';
if ($statusFilter !== '') {
    $sql .= " WHERE status = ?";
    $params[] = $statusFilter;
    $types = 's';
}
$sql .= " ORDER BY created_at DESC";

if (count($params) > 0) {
    $stmt = mysqli_prepare($conn, $sql);
    $refs = [&$types];
    foreach ($params as $k => $v) $refs[] = &$params[$k];
    call_user_func_array([$stmt, 'bind_param'], $refs);
    mysqli_stmt_execute($stmt);
    $orders = mysqli_stmt_get_result($stmt);
} else {
    $orders = mysqli_query($conn, $sql);
}
?>

<div class="admin-top">
    <h1><i class="fas fa-file-invoice"></i> Đơn hàng & Hóa đơn</h1>
    <div class="admin-actions">
        <a href="../index.php" class="btn btn-secondary"><i class="fas fa-external-link-alt"></i> Về trang chủ</a>
    </div>
</div>

<div class="admin-section">
    <form method="GET" class="admin-filter">
        <label>Trạng thái:</label>
        <select name="status" onchange="this.form.submit()">
            <option value="">Tất cả</option>
            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
            <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
            <option value="shipping" <?php echo $statusFilter === 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
            <option value="delivered" <?php echo $statusFilter === 'delivered' ? 'selected' : ''; ?>>Đã giao</option>
            <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
        </select>
    </form>

    <?php if (mysqli_num_rows($orders) === 0): ?>
        <p class="admin-muted">Không có đơn hàng nào.</p>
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
                    <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td><?php echo htmlspecialchars($o['username'] ?? '-'); ?></td>
                        <td><?php echo number_format($o['total'], 0, ',', '.'); ?> ₫</td>
                        <td><?php echo ($o['payment_method'] ?? 'cod') === 'bank' ? 'Chuyển khoản' : 'COD'; ?></td>
                        <td><span class="admin-badge admin-badge-<?php echo preg_replace('/[^a-z]/', '', strtolower($o['status'])); ?>"><?php echo htmlspecialchars($o['status']); ?></span></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></td>
                        <td>
                            <a href="../invoice.php?id=<?php echo $o['id']; ?>" class="btn btn-secondary btn-sm" target="_blank"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
                            <a href="orders.php?view=<?php echo $o['id']; ?><?php echo $statusFilter ? '&status=' . urlencode($statusFilter) : ''; ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
