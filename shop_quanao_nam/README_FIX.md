# 🔧 HƯỚNG DẪN SỬA LỖI HTTP 500

## Bước 1: Kiểm tra XAMPP
1. Mở **XAMPP Control Panel**
2. Đảm bảo **Apache** và **MySQL** đều đang chạy (nút "Stop" màu đỏ)
3. Nếu chưa chạy, click **"Start"** cho cả 2

## Bước 2: Kiểm tra lỗi chi tiết
Mở trình duyệt và vào:
```
http://localhost/shop_quanao_nam/test.php
```

File này sẽ hiển thị:
- ✓ MySQL có đang chạy không
- ✓ Database đã tồn tại chưa
- ✓ Các file có tồn tại không
- ✓ Session có hoạt động không

## Bước 3: Cài đặt Database
Nếu database chưa tồn tại, vào:
```
http://localhost/shop_quanao_nam/install.php
```

File này sẽ tự động:
- Tạo database `shop_quanao_nam`
- Tạo các bảng (products, users, orders, order_items)
- Chèn 6 sản phẩm mẫu

## Bước 4: Vào trang chủ
Sau khi cài đặt xong, vào:
```
http://localhost/shop_quanao_nam/index.php
```

## Nếu vẫn lỗi:

### Kiểm tra log lỗi
Mở file:
```
/Applications/XAMPP/xamppfiles/logs/error_log
```
Tìm dòng lỗi gần nhất để biết nguyên nhân.

### Xóa cache trình duyệt
- Chrome/Edge: `Ctrl+Shift+Delete` (Windows) hoặc `Cmd+Shift+Delete` (Mac)
- Chọn "Cached images and files"
- Click "Clear data"

### Restart Apache
1. Trong XAMPP, click **"Stop"** cho Apache
2. Đợi 2 giây
3. Click **"Start"** lại

### Kiểm tra quyền file
Đảm bảo các file PHP có quyền đọc:
```bash
chmod 644 *.php
chmod 644 config/*.php
```

## Các file quan trọng:
- `test.php` - Kiểm tra lỗi chi tiết
- `install.php` - Cài đặt database tự động  
- `index.php` - Trang chủ
- `config/db.php` - Cấu hình database

## Liên hệ hỗ trợ:
Nếu vẫn không được, gửi nội dung file `error_log` gần nhất để được hỗ trợ.
