# MOFLIX - Hệ Thống Đặt Vé Xem Phim Trực Tuyến (Cinema Booking System)

Dự án website đặt vé xem phim trực tuyến xây dựng theo mô hình MVC thuần bằng PHP & MySQL, giao diện hiện đại phong cách rạp phim.

---

## 🚀 Tính Năng Chính

### 1. Phía Khách Hàng (Client)
- **Xem phim:** Danh sách phim đang chiếu, sắp chiếu, phim hot theo thể loại.
- **Tìm kiếm realtime:** Gợi ý tức thì theo tên phim, đạo diễn, rạp chiếu.
- **Chọn suất chiếu & rạp:** Lọc theo ngày, rạp và khung giờ.
- **Sơ đồ chọn ghế trực quan:** Phân biệt ghế thường, ghế VIP, hiển thị ghế đã được đặt theo thời gian thực.
- **Thanh toán trực tuyến:** Tích hợp quét mã **VietQR (MB Bank)** tự động nhận diện STK, số tiền và nội dung chuyển khoản bảo mật.
- **Lịch sử vé đã đặt:** Tra cứu và kiểm tra lại danh sách vé của tài khoản.
- **Bình luận & đánh giá:** Bình luận và chấm điểm phim.

### 2. Trang Quản Trị (Admin Panel)
- **Tổng quan & Báo cáo thống kê:** Biểu đồ doanh thu, số vé đã bán, top phim ăn khách.
- **Quản lý rạp & phòng chiếu:** Thêm, sửa, xóa rạp, cấu hình số hàng / số cột ghế của từng phòng.
- **Quản lý phim & thể loại:** Upload poster, trailer, thời lượng, phân loại độ tuổi (P, T13, T16, T18).
- **Quản lý suất chiếu:** Kiểm tra chống trùng lịch chiếu tự động theo từng phòng.
- **Quản lý đơn đặt vé:** Cập nhật trạng thái đơn (Chờ thanh toán, Đã thanh toán, Đã sử dụng, Đã hủy).
- **Quản lý người dùng & phân quyền:** Super Admin, Admin, Nhân viên rạp, Khách hàng.

---

## 🛠️ Hướng Dẫn Cài Đặt

1. **Khởi động Local Server:**
   - Cài đặt và bật **Apache** & **MySQL** trong XAMPP hoặc Laragon.
2. **Cơ sở dữ liệu:**
   - Tạo database tên `cinema_mvc` trong phpMyAdmin (`utf8mb4_unicode_ci`).
   - Import tệp [`database.sql`](database.sql) vào database vừa tạo.
3. **Cấu hình kết nối:**
   - Kiểm tra thông số kết nối trong [`config/database.php`](config/database.php) (mặc định: `127.0.0.1`, user `root`, password rỗng).
4. **Khởi chạy:**
   - Mở trình duyệt và truy cập: `http://localhost/dat%20ve%20xim%20phim%20(DA1)/` (hoặc thư mục tương ứng trong `htdocs`).

---

## 🔑 Tài Khoản Mặc Định

| Vai trò | Email | Mật khẩu |
|---|---|---|
| **Super Admin** | `admin@gmail.com` | `17092007` |
| **Khách hàng mẫu** | `quangminh07hp@gmail.com` | `123456` |

