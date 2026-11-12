# Hệ thống quản lý kết quả rèn luyện sinh viên

Ứng dụng PHP/MySQL hỗ trợ quy trình đánh giá rèn luyện theo học kỳ: sinh viên tự chấm và nộp minh chứng, cán bộ lớp chấm, giáo viên chủ nhiệm duyệt, quản trị viên quản lý tiêu chí/đợt đánh giá và theo dõi báo cáo.

## Chức năng

- **Sinh viên:** tự đánh giá, lưu nháp, nộp bài, đính kèm PDF/ảnh, xem lịch sử và kết quả chính thức, gửi/theo dõi khiếu nại.
- **Cán bộ lớp:** theo dõi tiến độ lớp, chấm điểm các bài đã nộp (không tự chấm bài của mình), lập và in biên bản họp.
- **Giáo viên chủ nhiệm:** xem minh chứng, duyệt điểm, yêu cầu sinh viên chỉnh sửa và theo dõi tiến độ các lớp được phân công.
- **Quản trị viên:** quản lý tài khoản và hồ sơ lớp, khung tiêu chí, đợt đánh giá, khiếu nại; đối chiếu minh chứng, cập nhật điểm chính thức khi chấp nhận phúc khảo, xem thống kê xếp loại và xuất CSV theo lớp.
- **An toàn quy trình:** xác thực vai trò ở máy chủ, CSRF cho thao tác ghi, mật khẩu băm, yêu cầu đổi mật khẩu lần đầu/sau khi đặt lại, giới hạn truy cập file minh chứng.

## Chạy trên XAMPP (Windows)

1. Cài XAMPP có PHP 8+, MySQL/MariaDB và bật Apache, MySQL. Bật các extension `pdo_mysql`, `mbstring` và `fileinfo` trong cấu hình PHP.
2. Đặt thư mục `CNPM_DoAn` dưới `C:\xampp\htdocs\` hoặc cấu hình Apache để phục vụ thư mục dự án. Truy cập thư mục gốc của dự án; `.htaccess` sẽ chuyển yêu cầu vào `public/`.
3. Mở `config/database.php` và đặt host, cổng, tên database, username/password trùng cấu hình MySQL trên máy. Cấu hình mẫu dùng `127.0.0.1:3306`, database `ql_ren_luyen`, user `root` không mật khẩu.
4. Trong phpMyAdmin, import `database/schema.sql`, sau đó import `database/seed.sql`.
   **Cảnh báo:** `schema.sql` xóa và tạo lại các bảng của database `ql_ren_luyen`; sao lưu dữ liệu trước khi chạy lại trên hệ thống đã sử dụng.
5. Đảm bảo PHP có quyền ghi vào `storage/uploads/evidences/` và `storage/logs/`.
6. Mở `http://localhost/CNPM_DoAn/` (điều chỉnh URL theo vị trí thư mục thực tế).

## Tài khoản mẫu

Sau khi chạy `seed.sql`, mật khẩu mẫu là `123456`:

| Tài khoản | Vai trò |
|---|---|
| `admin` | Quản trị viên |
| `gv001` | Giáo viên chủ nhiệm |
| `22110001` | Cán bộ lớp |
| `22110002` | Sinh viên |

Tài khoản mẫu chỉ dùng thử nghiệm. Không dùng mật khẩu này hoặc `debug = true` khi triển khai thật. Đặt `debug` thành `false` trong `config/app.php`, đổi mật khẩu tài khoản mẫu và bảo vệ database bằng tài khoản riêng có quyền tối thiểu cần thiết.

## Quy trình dùng thử

1. Đăng nhập quản trị viên, kiểm tra học kỳ/khung tiêu chí, tạo hoặc gia hạn đợt đánh giá.
2. Sinh viên mở đợt, lưu nháp hoặc gửi bài kèm minh chứng nếu tiêu chí yêu cầu.
3. Cán bộ lớp chấm những bài đã nộp và gửi kết quả lên giáo viên chủ nhiệm.
4. Giáo viên chủ nhiệm duyệt hoặc yêu cầu chỉnh sửa; điểm chính thức chỉ hiện sau khi duyệt.
5. Sinh viên xem kết quả và gửi khiếu nại; quản trị viên phản hồi trong mục Khiếu nại.
6. Quản trị viên chọn đợt ở Thống kê & báo cáo để xem tiến độ và tải CSV.

## Cấu trúc chính

- `controllers/`, `models/`, `views/`: nghiệp vụ, truy vấn dữ liệu, giao diện theo vai trò.
- `config/`: cấu hình ứng dụng, database, hằng số và menu.
- `database/schema.sql`, `database/seed.sql`: cấu trúc database và dữ liệu thử nghiệm.
- `public/`: entry point, CSS và JavaScript công khai.
- `storage/uploads/evidences/`: minh chứng nằm ngoài web root và chỉ được phục vụ sau khi kiểm tra quyền.