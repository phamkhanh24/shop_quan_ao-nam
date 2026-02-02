<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị - Nhóm 6</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-wrap { display: flex; min-height: 100vh; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .admin-sidebar {
            width: 220px; background: #1a1a2e; color: #eee; padding: 24px 0;
            flex-shrink: 0;
        }
        .admin-sidebar h2 { font-size: 1rem; padding: 0 20px 16px; border-bottom: 1px solid #333; margin-bottom: 16px; }
        .admin-sidebar a {
            display: block; padding: 12px 20px; color: #ccc; text-decoration: none;
            transition: background .2s, color .2s;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(255,255,255,.08); color: #fff; }
        .admin-sidebar .divider { height: 1px; background: #333; margin: 12px 0; }
        .admin-main { flex: 1; padding: 24px; background: #f5f5f5; }
        .admin-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .admin-top h1 { font-size: 1.5rem; margin: 0; }
        .admin-actions { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .admin-actions .btn { display: inline-flex; align-items: center; gap: 8px; }
        .admin-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .admin-stat-card {
            background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.08);
            display: flex; align-items: center; gap: 16px;
        }
        .admin-stat-card i { font-size: 2rem; color: #c41e3a; }
        .admin-stat-value { display: block; font-size: 1.5rem; font-weight: 700; color: #111; }
        .admin-stat-label { font-size: 0.9rem; color: #666; }
        .admin-section { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,.08); margin-bottom: 24px; }
        .admin-section h2 { font-size: 1.1rem; margin: 0 0 16px; }
        .admin-table-wrap { overflow-x: auto; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th, .admin-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .admin-table th { background: #f9f9f9; font-weight: 600; }
        .admin-badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; }
        .admin-badge-pending { background: #fef3c7; color: #92400e; }
        .admin-badge-confirmed { background: #dbeafe; color: #1e40af; }
        .admin-badge-shipping { background: #e0e7ff; color: #3730a3; }
        .admin-badge-delivered { background: #d1fae5; color: #065f46; }
        .admin-badge-cancelled { background: #fee2e2; color: #991b1b; }
        .admin-muted { color: #666; font-size: 0.95rem; }
        .admin-filter { margin-bottom: 16px; display: flex; align-items: center; gap: 12px; }
        .admin-filter select { padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd; }
        .admin-order-meta { margin-bottom: 20px; font-size: 0.95rem; }
        .admin-order-meta p { margin: 6px 0; }
        .admin-status-form { margin-bottom: 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .admin-status-form select { padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd; }
        .admin-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; }
        .admin-order-total { margin-top: 16px; font-size: 1.1rem; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 6px; font-size: 0.95rem; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #c41e3a; color: #fff; }
        .btn-primary:hover { background: #a01830; }
        .btn-secondary { background: #f1f1f1; color: #333; border: 1px solid #ddd; }
        .btn-secondary:hover { background: #e5e5e5; }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="admin-wrap">
    <aside class="admin-sidebar">
        <h2><i class="fas fa-cog"></i> Quản trị</h2>
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'products.php' || basename($_SERVER['PHP_SELF']) === 'product-form.php' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Sản phẩm</a>
        <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' || basename($_SERVER['PHP_SELF']) === 'order-view.php' ? 'active' : ''; ?>"><i class="fas fa-file-invoice"></i> Đơn hàng & Hóa đơn</a>
        <div class="divider"></div>
        <a href="../index.php"><i class="fas fa-external-link-alt"></i> Về trang chủ</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
    </aside>
    <main class="admin-main">
