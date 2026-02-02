<?php
require_once 'auth.php';

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    
    // Check if product exists in orders
    $check_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as cnt FROM order_items WHERE product_id = ?");
    mysqli_stmt_bind_param($check_stmt, "i", $id);
    mysqli_stmt_execute($check_stmt);
    $check_res = mysqli_stmt_get_result($check_stmt);
    $check_row = mysqli_fetch_assoc($check_res);

    if ($check_row['cnt'] > 0) {
        $error = "Không thể xóa sản phẩm này vì đã có trong đơn hàng. Hãy ẩn sản phẩm thay vì xóa.";
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Đã xóa sản phẩm thành công!";
        } else {
            $error = "Lỗi xóa sản phẩm: " . mysqli_error($conn);
        }
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Count total
$total_res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM products");
$total_row = mysqli_fetch_assoc($total_res);
$total_products = $total_row['cnt'];
$total_pages = ceil($total_products / $limit);

// Get products
$sql = "SELECT * FROM products ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include 'header.php';
?>
<div class="admin-top">
    <h1>Quản lý sản phẩm</h1>
    <div class="admin-actions">
        <a href="product-form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm sản phẩm</a>
    </div>
</div>

<?php if (isset($success)): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <?php echo $success; ?>
    </div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="admin-section">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Kho</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td>
                        <img src="../assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt="" class="admin-thumb" onerror="this.src='../assets/images/ao1.jpg'">
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                    </td>
                    <td><?php echo number_format($row['price'], 0, ',', '.'); ?> ₫</td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="product-form.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i> Sửa</a>
                            <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');" style="display: inline;">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn btn-sm" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;"><i class="fas fa-trash"></i> Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div style="margin-top: 20px; display: flex; gap: 5px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="btn btn-secondary btn-sm" style="<?php echo $page === $i ? 'background: #c41e3a; color: white; border-color: #c41e3a;' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
