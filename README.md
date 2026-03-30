# Plugin: Student Manager
Đây là bài tập thực hành lập trình Plugin quản lý sinh viên trên nền tảng WordPress.

## 1. Thông tin sinh viên
- **Họ và tên:** Vũ Thị Hồng
- **Mã sinh viên:** (Bạn điền MSSV của bạn vào đây)
- **Lớp:** (Bạn điền tên lớp vào đây)

## 2. Các chức năng đã hoàn thành
- [x] Đăng ký Custom Post Type "Sinh viên" với biểu tượng Dashicon.
- [x] Tạo Meta Box nhập liệu: MSSV (text), Lớp (dropdown), Ngày sinh (date).
- [x] Xử lý bảo mật dữ liệu bằng Nonce và Sanitize.
- [x] Tạo Shortcode `[danh_sach_sinh_vien]` hiển thị bảng danh sách sinh viên.

## 3. Kết quả hình ảnh

### Giao diện Quản trị (Backend)
Đây là nơi nhập thông tin sinh viên với đầy đủ các trường yêu cầu.
![Giao diện Admin](https://github.com/hongvt05/student-manager/blob/main/images/z7674069449368_dc4833f5cdaf456daec494730792bbb7.jpg?raw=true)

### Giao diện Hiển thị (Frontend)
Danh sách sinh viên hiển thị dưới dạng bảng khi sử dụng shortcode.
![Giao diện Bảng](https://github.com/hongvt05/student-manager/blob/main/images/%E1%BA%A2nh%20ch%E1%BB%A5p%20m%C3%A0n%20h%C3%ACnh%202026-03-30%20191247.png?raw=true)

## 4. Hướng dẫn sử dụng
1. Tải thư mục plugin này vào đường dẫn `wp-content/plugins/`.
2. Vào trang Quản trị WordPress > Plugins > Kích hoạt "Student Manager".
3. Thêm dữ liệu sinh viên mới ở menu "Sinh viên".
4. Tạo một trang mới và dán mã `[danh_sach_sinh_vien]` để xem kết quả.
