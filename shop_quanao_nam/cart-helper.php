<?php
/**
 * Chuẩn hóa giỏ hàng thành [product_id => quantity] và trả về tổng số sản phẩm.
 */
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$raw = &$_SESSION['cart'];

// Nếu đang là mảng [id, id, ...] (key 0,1,2...) thì chuyển sang [id => qty]
if (!empty($raw)) {
    $k = array_keys($raw);
    $sequential = ($k === range(0, count($raw) - 1));
    if ($sequential) {
        $counts = [];
        foreach ($raw as $id) {
            $id = (int) $id;
            if ($id > 0) $counts[$id] = ($counts[$id] ?? 0) + 1;
        }
        $_SESSION['cart'] = $counts;
    }
}

function cart_total_items() {
    $c = $_SESSION['cart'] ?? [];
    if (empty($c)) return 0;
    return is_string(key($c)) || is_int(key($c)) ? array_sum($c) : count($c);
}
