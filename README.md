Nhóm 3: Dự án Lập trình Web - Website Tin tức / Blog
Hướng dẫn chạy dự án trên Local (XAMPP)
1. Cài đặt XAMPP (hỗ trợ PHP 8.x và MySQL).
2. Clone repository này vào thư mục `C:\xampp\htdocs\`:
   ```bash
<<<<<<< HEAD
   git clone [https://github.com/myuyen291007/nhom3-lap-trinh-web.git]
=======
   git clone [https://github.com/myuyen291007//nhom3-lap-trinh-web/public/.git]
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
# Phân công thành viên & Tiến độ thực hiện
- TV1 [Nguyễn Mỹ Uyên - Trưởng nhóm] (myuyen291007): Dựng khung MVC, CSDL, Xác thực (Auth), Bảo mật CSRF/XSS và Quản lý tài khoản. Các file đã hoàn thiện: database/schema.sql, config/database.php, app/core/*, AuthController.php, UserController.php, UserModel.php, app/Views/auth/*, app/Views/admin/users/*.
## Ảnh minh chứng hoạt động
1. Form đăng nhập (/login)
![Form đăng nhập](docs/screenshots/form_login.png)
2. Form đăng ký (/register)
![Form đăng ký](docs/screenshots/form_register.png)
3. Trang quản lý tài khoản (/admin/users)
![Quản lý tài khoản](docs/screenshots/form_admin-users.png)
4. Form thông tin cá nhân (/profile)
![Thông tin cá nhân](docs/screenshots/form_thongtincanhan.png)

- TV2 - [Ngô Phương Thùy]: Quản lý Danh mục (Category) (Đang thực hiện trên nhánh feat/tv2-category).
## Ảnh minh chứng hoạt động
1. Trang chủ (/)
![Trang chủ](docs/screenshots/tv2-trang-chu.jpg)
2. Quản lý Danh mục (/admin/categories) - 1
![Quản lý Danh mục 1](docs/screenshots/tv2-danh-muc1.png)
3. Quản lý Danh mục (/admin/categories) - 2
![Quản lý Danh mục 2](docs/screenshots/tv2-danh-muc2.jpg)
4. Quản lý Danh mục (/admin/categories) - 3
![Quản lý Danh mục 3](docs/screenshots/tv2-danh-muc3.jpg)
5. Quản lý Danh mục (/admin/categories) - 4
![Quản lý Danh mục 4](docs/screenshots/tv2-danh-muc4.jpg)
6. Quản lý Thẻ (/admin/tags)
![Quản lý Thẻ](docs/screenshots/tv2-the.jpg)

- TV3 - [Phạm Thị Hải Yến]: Quản lý Bài viết (Post) — đã hoàn thiện CRUD, validation phía server, upload ảnh an toàn (Post.php, PostController.php, app/Views/posts/*) và đã merge vào main.
## Ảnh minh chứng hoạt động
1. Danh sách bài viết: ![Danh sách bài viết](docs/screenshots/tv3_posts_list.png)
2. Form thêm/sửa bài viết: ![Form thêm/sửa bài viết](docs/screenshots/tv3_post_create.png)
- TV4 - [Nguyễn Thị Thu Hiền]: Kiểm duyệt và Bình luận (Đang thực hiện trên nhánh feat/tv4-moderation).
- TV5 - [Nguyễn Đức Quý Quân]: Thống kê và Tìm kiếm (Đang thực hiện trên nhánh feat/tv5-dashboard).