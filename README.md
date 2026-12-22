Nhóm 3: Dự án Lập trình Web - Website Tin tức / Blog
Hướng dẫn chạy dự án trên Local (XAMPP)
1. Cài đặt XAMPP (hỗ trợ PHP 8.x và MySQL).
2. Clone repository này vào thư mục `C:\xampp\htdocs\`:
   ```bash
   git clone [https://github.com/myuyen291007/nhom3-lap-trinh-web.git]
# Phân công thành viên & Tiến độ thực hiện
- TV1 (Nguyễn Mỹ Uyên) - [Tên của em] (myuyen291007): Dựng khung MVC, CSDL, Xác thực (Auth), Bảo mật CSRF/XSS và Quản lý tài khoản. Các file đã hoàn thiện: database/schema.sql, config/database.php, app/core/*, AuthController.php, UserController.php, UserModel.php, app/Views/auth/*, app/Views/admin/users/*.
## Ảnh minh chứng hoạt động
1. Form đăng nhập (/login)
![Form đăng nhập](docs/screenshots/form_login.png)
2. Form đăng ký (/register)
![Form đăng ký](docs/screenshots/form_register.png)
3. Trang quản lý tài khoản (/admin/users)
![Quản lý tài khoản](docs/screenshots/form_admin-users.png)
4. Form thông tin cá nhân (/profile)
![Thông tin cá nhân](docs/screenshots/form_thongtincanhan.png)
- TV2 - [Nguyễn Thị Thu Hiền]: Quản lý Danh mục (Category) (Đang thực hiện trên nhánh feat/tv2-category).
- TV3 - [Phạm Thị Hải Yến]: Quản lý Bài viết (Post) (Đang thực hiện trên nhánh feat/tv3-post).
- TV4 - [Ngô Phương Thùy]: Kiểm duyệt và Bình luận (Đang thực hiện trên nhánh feat/tv4-moderation).
- TV5 - [Nguyễn Đức Quý Quân]: Thống kê và Tìm kiếm (Đang thực hiện trên nhánh feat/tv5-dashboard).