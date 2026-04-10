# 🎓 LMS Pro - Hệ Thống Quản Lý Khóa Học

Một hệ thống quản lý khóa học (Course Management System) trực tuyến hiện đại, được xây dựng bằng Laravel kết hợp với giao diện Tailwind CSS bóng bẩy và các hiệu ứng tương tác mượt mà từ Alpine.js.

## 🚀 Công nghệ sử dụng
- **Backend:** Laravel (PHP)
- **Frontend:** Blade Template, Tailwind CSS (CDN), Alpine.js (CDN)
- **Database:** MySQL / SQLite (Hỗ trợ Eloquent ORM)
- **Kiến trúc:** MVC, Repository Pattern (Cơ bản), Form Requests, Soft Deletes.

## ✨ Tính năng nổi bật
1. **Quản lý Khóa học (CRUD):** Thêm, sửa, xóa (Soft Delete), upload ảnh bìa tự động preview.
2. **Quản lý Giáo trình (Nested CRUD):** Quản lý bài học lồng bên trong từng khóa học, sắp xếp theo thứ tự.
3. **Ghi danh Học viên (Many-to-Many):** Đăng ký khóa học cho học viên, tự động nhận diện học viên cũ/mới qua email.
4. **Dashboard Thống kê:** Thống kê tổng quan bằng Widget, hiển thị Khóa học Bán chạy, Doanh thu chi tiết qua Modal (Pop-up).
5. **Tìm kiếm & Lọc:** Bộ lọc nâng cao theo Tên, Giá, Trạng thái (Draft/Published) và Sắp xếp thông minh.

---

## 🛠️ Hướng dẫn cài đặt và chạy dự án

Dự án này rất dễ cài đặt vì **không yêu cầu cài đặt Node.js/NPM** (Frontend dùng CDN). Bạn chỉ cần môi trường PHP cơ bản (Khuyên dùng **Laragon** hoặc **XAMPP**).

### Bước 1: Clone dự án và cài đặt thư viện
Mở Terminal tại thư mục dự án và chạy lệnh:
```bash
composer install

Bước 2: Cấu hình biến môi trường (.env)
cp .env.example .env

Sau đó, mở file .env lên và cấu hình Database (nếu bạn dùng Laragon, thường thông số mặc định là thế này):
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ten_database_cua_ban
DB_USERNAME=root
DB_PASSWORD=

Bước 3: Khởi tạo dữ liệu
Tạo khóa bảo mật cho ứng dụng: php artisan key:generate
Chạy Migration để tạo các bảng trong Database: php artisan migrate

Bước 4: Cấu hình lưu trữ Ảnh (Storage)
Để hệ thống hiển thị được ảnh khóa học khi upload, bạn phải tạo link liên kết thư mục storage ra public:
php artisan storage:link

Bước 5: Chạy ứng dụng
php artisan serve
http://127.0.0.1:8000

Cấu trúc thư mục quan trọng
app/Http/Controllers/: Chứa logic xử lý (CourseController, LessonController, EnrollmentController, DashboardController).
app/Models/: Chứa các Model và định nghĩa Relationship (1-N, N-N).
app/Http/Requests/: Chứa các class Validation form.
resources/views/: Chứa giao diện Blade Template (Layouts, Courses, Lessons, Enrollments, Dashboard).
routes/web.php: Nơi định nghĩa toàn bộ đường dẫn (Bao gồm Nested Routes).

