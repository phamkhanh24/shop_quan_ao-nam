<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
$error = null;
$success = null;

// Fetch product if Edit mode
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($res);
    if (!$product) {
        header("Location: products.php");
        exit;
    }
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    
    // Image Handling
    $image = $product ? $product['image'] : 'ao1.jpg'; // Default or keep old
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $newName = uniqid() . '.' . $ext;
            $dest = __DIR__ . '/../assets/images/' . $newName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $image = $newName;
            } else {
                $error = "Không thể upload ảnh. Vui lòng kiểm tra quyền thư mục.";
            }
        } else {
            $error = "Chỉ chấp nhận file ảnh (JPG, PNG, WEBP).";
        }
    }

    if (!$error) {
        if ($id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, price=?, stock=?, category=?, description=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sdisssi", $name, $price, $stock, $category, $description, $image, $id);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Cập nhật sản phẩm thành công!";
                // Refresh data
                $product['name'] = $name;
                $product['price'] = $price;
                $product['stock'] = $stock;
                $product['category'] = $category;
                $product['description'] = $description;
                $product['image'] = $image;
            } else {
                $error = "Lỗi cập nhật: " . mysqli_error($conn);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, stock, category, description, image) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sdisss", $name, $price, $stock, $category, $description, $image);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: products.php");
                exit;
            } else {
                $error = "Lỗi thêm mới: " . mysqli_error($conn);
            }
        }
    }
}

include 'header.php';
?>

<div class="admin-top">
    <h1><?php echo $id > 0 ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới'; ?></h1>
    <div class="admin-actions">
        <a href="products.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<?php if ($success): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="admin-section">
    <form action="" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tên sản phẩm</label>
                    <input type="text" name="name" required value="<?php echo $product ? htmlspecialchars($product['name']) : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Giá (VNĐ)</label>
                        <input type="number" name="price" required min="0" value="<?php echo $product ? (int)$product['price'] : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số lượng kho</label>
                        <input type="number" name="stock" required min="0" value="<?php echo $product ? (int)$product['stock'] : '100'; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Danh mục</label>
                    <select name="category" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="">-- Chọn danh mục --</option>
                        <?php
                        $cats = ['Áo thun', 'Áo sơ mi', 'Áo polo', 'Áo khoác', 'Quần tây', 'Quần Jeans', 'Quần Cargo', 'Quần Short', 'Khác'];
                        foreach ($cats as $c) {
                            $selected = ($product && $product['category'] === $c) ? 'selected' : '';
                            echo "<option value=\"$c\" $selected>$c</option>";
                        }
                        ?>
                    </select>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mô tả</label>
                    <textarea name="description" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"><?php echo $product ? htmlspecialchars($product['description']) : ''; ?></textarea>
                </div>
            </div>

            <div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Hình ảnh</label>
                    <?php if ($product && $product['image']): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="../assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Current Image" style="max-width: 100%; max-height: 200px; border-radius: 6px; border: 1px solid #ddd;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                    <p style="margin-top: 5px; color: #666; font-size: 0.85rem;">Để trống nếu không muốn thay đổi ảnh (khi sửa).</p>
                </div>
            </div>
        </div>

        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #eee;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-size: 1rem;">
                <i class="fas fa-save"></i> <?php echo $id > 0 ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm'; ?>
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
