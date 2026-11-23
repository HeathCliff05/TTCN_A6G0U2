<!--
Tài liệu nguồn Backend & Database của AoiBara.
Nội dung kỹ thuật và trạng thái được giữ theo tài liệu gốc.
Chỉ chuẩn hóa cách trình bày Markdown và bổ sung mục lục.
-->

# AOIBARA – BACKEND & DATABASE ARCHITECTURE
## TÀI LIỆU NGUỒN ĐỒNG BỘ AI

**Vai trò tài liệu:** Nguồn thông tin chính thức về kiến trúc Backend, công nghệ, Database và nguyên tắc phối hợp Frontend - Backend của dự án AoiBara.

**Nguyên tắc:** Các quyết định được ghi là ĐÃ CHỐT phải được những cuộc trò chuyện AI khác tuân thủ. Những nội dung ghi là CHƯA CHỐT không được tự suy diễn thành quy định chính thức.


## MỤC LỤC

- [I. Kiến trúc hệ thống](#i-kiến-trúc-hệ-thống)
- [II. Database](#ii-database)
- [III. Model và Eloquent](#iii-model-và-eloquent)
- [IV. Nguyên tắc nghiệp vụ Backend](#iv-nguyên-tắc-nghiệp-vụ-backend)
- [V. Quy ước Frontend - Backend](#v-quy-ước-frontend---backend)
- [VI. Quy ước API – trạng thái chốt](#vi-quy-ước-api--trạng-thái-chốt)
- [VII. Tiến độ và trạng thái hiện tại](#vii-tiến-độ-và-trạng-thái-hiện-tại)
- [VIII. Thứ tự triển khai tiếp theo](#viii-thứ-tự-triển-khai-tiếp-theo)
- [IX. Nguyên tắc đồng bộ AI](#ix-nguyên-tắc-đồng-bộ-ai)

---

# I. KIẾN TRÚC HỆ THỐNG

## 1. Kiến trúc tổng thể

AoiBara sử dụng kiến trúc Laravel Full-stack MVC.

Frontend và Backend nằm trong cùng một dự án Laravel, không tách thành hai dự án độc lập.

Mô hình xử lý:

Browser → Route → Controller → Model → MySQL

Controller → Blade View → Browser

Các thành phần:

- Model: Đại diện dữ liệu và tương tác với Database thông qua Eloquent ORM.
- View: Hiển thị giao diện bằng Laravel Blade.
- Controller: Tiếp nhận yêu cầu, xử lý nghiệp vụ, tương tác với Model và trả kết quả.
- Route: Định tuyến yêu cầu đến Controller.
- Middleware: Kiểm soát các yêu cầu và quyền truy cập.
- MySQL: Lưu trữ dữ liệu hệ thống.

Không triển khai React, Vue hoặc Next.js thành Frontend độc lập trong kiến trúc hiện tại.

## 2. Công nghệ chính thức

| Thành phần | Công nghệ |
|---|---|
| Backend Framework | Laravel 13.11 |
| Ngôn ngữ Backend | PHP 8.3.36 x64 |
| Database | MySQL |
| ORM | Laravel Eloquent |
| Frontend Template | Laravel Blade |
| HTML | HTML5 |
| CSS Framework | Bootstrap 5 |
| CSS | CSS3 |
| JavaScript | JavaScript thuần |
| Build Tool | Vite |
| Package Manager | npm |
| IDE | Visual Studio Code |
| Database Management | MySQL Workbench |
| Local Development | Laragon Full |
| Hệ điều hành phát triển | Windows 11 |
| Quản lý mã nguồn | Git / GitHub |

## 3. Nguyên tắc kiến trúc

1. Backend và Frontend cùng hoạt động trong một dự án Laravel.
2. Frontend không truy cập trực tiếp MySQL.
3. Frontend nhận dữ liệu thông qua cơ chế truyền dữ liệu của Laravel.
4. Backend chịu trách nhiệm xử lý nghiệp vụ và kiểm tra dữ liệu phía máy chủ.
5. Model và Database là nguồn dữ liệu chính thức.
6. Controller không được tùy tiện thay đổi quy tắc nghiệp vụ đã thống nhất.
7. Không tự ý bổ sung framework hoặc thay đổi kiến trúc khi chưa được nhóm trưởng phê duyệt.

---

# II. DATABASE

## 1. Thông tin Database

- Tên Database: `aoibara`
- Hệ quản trị: MySQL
- Mô hình: Cơ sở dữ liệu quan hệ.
- Tổng số bảng chính: 13.

Cấu hình kết nối trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aoibara
DB_USERNAME=root
DB_PASSWORD=
```

Nếu thay đổi cấu hình `.env`, cần chạy:

```bash
php artisan config:clear
```

## 2. Danh sách 13 bảng chính

### 2.1. users

Quản lý tài khoản, vai trò và số dư coin.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| name | VARCHAR(100) |
| email | VARCHAR(255), UNIQUE |
| password | VARCHAR(255) |
| role | VARCHAR(20) |
| avatar | VARCHAR(255) |
| status | VARCHAR(20) |
| coin_balance | BIGINT UNSIGNED |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 2.2. stories

Quản lý truyện và trạng thái kiểm duyệt.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| author_id | BIGINT UNSIGNED, FK |
| title | VARCHAR(255) |
| description | TEXT |
| cover_image | VARCHAR(255) |
| status | VARCHAR(20) |
| approval_status | VARCHAR(20) |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 2.3. chapters

Quản lý nội dung chương, chương VIP, lượt xem và kiểm duyệt.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| story_id | BIGINT UNSIGNED, FK |
| title | VARCHAR(255) |
| chapter_number | INT UNSIGNED |
| content | LONGTEXT |
| pending_content | LONGTEXT |
| is_vip | BOOLEAN |
| coin_price | BIGINT UNSIGNED |
| views_count | BIGINT UNSIGNED |
| approval_status | VARCHAR(20) |
| edit_status | VARCHAR(20) |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 2.4. genres

Quản lý thể loại truyện.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| name | VARCHAR(100), UNIQUE |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 2.5. story_genre

Bảng trung gian liên kết truyện và thể loại.

| Trường | Kiểu dữ liệu |
|---|---|
| story_id | BIGINT UNSIGNED, PK, FK |
| genre_id | BIGINT UNSIGNED, PK, FK |

Khóa chính kép: `(story_id, genre_id)`.

Bảng này không cần Model Eloquent riêng bắt buộc; có thể sử dụng quan hệ belongsToMany.

### 2.6. libraries

Lưu danh sách truyện người dùng theo dõi.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| story_id | BIGINT UNSIGNED, FK |
| created_at | TIMESTAMP |

### 2.7. reading_histories

Lưu chương đọc gần nhất của người dùng.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| story_id | BIGINT UNSIGNED, FK |
| chapter_id | BIGINT UNSIGNED, FK |
| last_read_at | DATETIME |

### 2.8. comments

Quản lý bình luận trên truyện.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| story_id | BIGINT UNSIGNED, FK |
| content | TEXT |
| status | VARCHAR(20) |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 2.9. coin_transactions

Lưu lịch sử giao dịch coin.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| type | VARCHAR(20) |
| amount | BIGINT UNSIGNED |
| description | TEXT |
| created_at | TIMESTAMP |

### 2.10. chapter_unlocks

Lưu thông tin người dùng mở khóa chương VIP.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| chapter_id | BIGINT UNSIGNED, FK |
| coin_price | BIGINT UNSIGNED |
| created_at | TIMESTAMP |

### 2.11. author_requests

Quản lý yêu cầu đăng ký quyền tác giả.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| reason | TEXT |
| status | VARCHAR(20) |
| reviewed_by | BIGINT UNSIGNED, FK |
| reviewed_at | DATETIME |
| created_at | TIMESTAMP |

### 2.12. story_management_requests

Quản lý yêu cầu ẩn hoặc ngừng phát hành truyện.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| story_id | BIGINT UNSIGNED, FK |
| author_id | BIGINT UNSIGNED, FK |
| type | VARCHAR(20) |
| reason | TEXT |
| status | VARCHAR(20) |
| reviewed_by | BIGINT UNSIGNED, FK |
| reviewed_at | DATETIME |
| created_at | TIMESTAMP |

### 2.13. notifications

Lưu thông báo gửi đến người dùng.

| Trường | Kiểu dữ liệu |
|---|---|
| id | BIGINT UNSIGNED, PK |
| user_id | BIGINT UNSIGNED, FK |
| title | VARCHAR(255) |
| content | TEXT |
| type | VARCHAR(50) |
| is_read | BOOLEAN |
| created_at | TIMESTAMP |

## 3. Các quan hệ Database

1. USERS – STORIES: 1-N.
2. STORIES – CHAPTERS: 1-N.
3. STORIES – STORY_GENRE – GENRES: N-N.
4. USERS – LIBRARIES – STORIES: N-N.
5. USERS – READING_HISTORIES: 1-N.
6. STORIES – READING_HISTORIES: 1-N.
7. CHAPTERS – READING_HISTORIES: 1-N.
8. USERS – COMMENTS: 1-N.
9. STORIES – COMMENTS: 1-N.
10. USERS – COIN_TRANSACTIONS: 1-N.
11. USERS – CHAPTER_UNLOCKS – CHAPTERS: N-N.
12. USERS – AUTHOR_REQUESTS: 1-N.
13. USERS – STORY_MANAGEMENT_REQUESTS: 1-N.
14. STORIES – STORY_MANAGEMENT_REQUESTS: 1-N.
15. USERS – NOTIFICATIONS: 1-N.
16. USERS – AUTHOR_REQUESTS qua reviewed_by: 1-N.
17. USERS – STORY_MANAGEMENT_REQUESTS qua reviewed_by: 1-N.

## 4. Các ràng buộc dữ liệu bắt buộc

- Email người dùng không được trùng.
- Tên thể loại không được trùng.
- Số thứ tự chương không được trùng trong cùng một truyện.
- Một người dùng chỉ được thêm một truyện một lần vào thư viện.
- Mỗi người dùng chỉ có một bản ghi lịch sử đọc cho mỗi truyện.
- Chương lưu trong lịch sử đọc phải thuộc truyện tương ứng.
- Mỗi người dùng chỉ được mở khóa một lần đối với cùng một chương VIP.
- Chương miễn phí có giá 0 coin.
- Chương VIP phải có giá lớn hơn 0.
- Số dư coin và số lượng coin giao dịch không được âm.
- Chỉ chương được phép truy cập mới được tính lượt xem.
- Mỗi lần truy cập hợp lệ được tính một lượt xem.
- Nội dung chỉnh sửa chương phải lưu riêng trong `pending_content`, không ghi đè nội dung chính thức trước khi được duyệt.
- Việc mở khóa VIP phải bảo đảm trừ coin, ghi nhận giao dịch và cấp quyền đọc được thực hiện đồng bộ.
- Mật khẩu phải được băm trước khi lưu.
- Các trường trạng thái và loại giao dịch phải tuân theo những giá trị hợp lệ do hệ thống quy định.

Các ràng buộc UNIQUE quan trọng:

```text
genres:
    UNIQUE(name)

chapters:
    UNIQUE(story_id, chapter_number)

libraries:
    UNIQUE(user_id, story_id)

reading_histories:
    UNIQUE(user_id, story_id)

chapter_unlocks:
    UNIQUE(user_id, chapter_id)
```

## 5. Những điều chỉnh đã thực hiện trong Migration

Trong quá trình triển khai thực tế:

- `users.coin_balance` sử dụng `unsignedBigInteger` và `default(0)`.
- `chapters.views_count` sử dụng `unsignedBigInteger` và `default(0)`.
- Tên trường chính thức là `views_count`, không phải `view_count`.
- `notifications.is_read` sử dụng `boolean` và `default(false)`.
- `author_requests.reviewed_by` và `reviewed_at` được cho phép NULL khi yêu cầu chưa được xét duyệt.
- `story_management_requests.reviewed_by` và `reviewed_at` được cho phép NULL khi yêu cầu chưa được xét duyệt.

Các thay đổi nullable đối với trường xét duyệt là quyết định triển khai để phù hợp với trạng thái yêu cầu đang chờ xử lý; cần giữ đồng bộ với tài liệu thiết kế khi cập nhật báo cáo.

## 6. Migration và quản lý dữ liệu

Migration là lịch sử thay đổi cấu trúc Database.

Quy tắc:

- Migration đã triển khai trên môi trường dùng chung không được tùy tiện sửa nội dung.
- Khi cần thay đổi cấu trúc Database đã triển khai, tạo migration mới.
- `php artisan migrate` dùng để chạy migration chưa thực hiện.
- `php artisan migrate:status` dùng để kiểm tra trạng thái.
- `php artisan migrate:fresh` xóa toàn bộ bảng rồi tạo lại; chỉ sử dụng trên môi trường phát triển khi chấp nhận mất dữ liệu.
- Không sử dụng `migrate:fresh` trên Database thật.
- Phải backup trước các thay đổi quan trọng.
- Git quản lý mã nguồn, không thay thế backup Database.

---

# III. MODEL VÀ ELOQUENT

## 1. Các Model đã tạo

12 Model:

1. User
2. Story
3. Chapter
4. Genre
5. Library
6. ReadingHistory
7. Comment
8. CoinTransaction
9. ChapterUnlock
10. AuthorRequest
11. StoryManagementRequest
12. Notification

Không cần tạo Model riêng cho `story_genre` nếu chỉ sử dụng bảng pivot thông qua belongsToMany.

## 2. Trạng thái triển khai

- Migration: Đã hoàn thành.
- Database: Đã chạy migrate:fresh thành công sau khi chỉnh sửa.
- Model: Đã tạo đủ 12 Model.
- Quan hệ Eloquent: Đang triển khai.
- Controller: Chưa triển khai đầy đủ.
- Route: Chưa chốt hợp đồng hoàn chỉnh.
- Nghiệp vụ: Chưa triển khai đầy đủ.

## 3. Nguyên tắc Eloquent

Các quan hệ được xây dựng dựa trên khóa ngoại thực tế:

- hasMany: quan hệ một-nhiều.
- belongsTo: quan hệ ngược về bản ghi cha.
- belongsToMany: quan hệ nhiều-nhiều qua bảng trung gian.

Không tự tạo quan hệ hoặc khóa ngoại không tồn tại trong thiết kế.

---

# IV. NGUYÊN TẮC NGHIỆP VỤ BACKEND

## 1. Tài khoản

- Mật khẩu phải được băm trước khi lưu.
- Các chức năng yêu cầu đăng nhập phải xác thực người dùng.
- Quyền truy cập phải phù hợp với vai trò được cấp.
- Backend chịu trách nhiệm kiểm tra quyền, không tin tưởng dữ liệu quyền do Frontend gửi lên.

## 2. Truyện và chương

- Truyện thuộc tác giả thông qua `author_id`.
- Chương thuộc truyện thông qua `story_id`.
- Nội dung chương chỉnh sửa chờ duyệt phải lưu trong `pending_content`.
- Nội dung chính thức không được ghi đè trước khi được duyệt.
- Chương chỉ được tính lượt xem khi người dùng có quyền truy cập hợp lệ.

## 3. Coin và mở khóa VIP

Đây là nghiệp vụ yêu cầu tính toàn vẹn dữ liệu cao.

Khi mở khóa chương VIP, Backend phải thực hiện đồng bộ:

1. Kiểm tra chương có phải VIP không.
2. Kiểm tra người dùng đã mở khóa chưa.
3. Kiểm tra số dư coin.
4. Trừ coin.
5. Ghi nhận giao dịch.
6. Tạo bản ghi chapter_unlocks.
7. Hoàn tất giao dịch database.

Các thao tác phải nằm trong một database transaction để tránh tình trạng đã trừ coin nhưng chưa cấp quyền đọc hoặc ngược lại.

Hệ thống chỉ mô phỏng chức năng nạp và sử dụng coin, không thực hiện giao dịch tiền thật.

## 4. Phân quyền

Các vai trò hệ thống được xác định trong trường `users.role`.

Các tác nhân nghiệp vụ gồm:

- Khách.
- Người đọc.
- Tác giả.
- Quản trị viên.

Giá trị chuỗi chính thức của role và trạng thái chưa được chốt đầy đủ trong tài liệu này. Không tự tạo ENUM hoặc giá trị trạng thái rồi coi là quyết định chính thức.

---

# V. QUY ƯỚC FRONTEND - BACKEND

## 1. Kiến trúc giao tiếp

AoiBara sử dụng Laravel Blade và mô hình Full-stack MVC.

Cơ chế truyền dữ liệu chính dự kiến:

Controller → Blade View

Ví dụ:

```php
return view('stories.index', [
    'stories' => $stories
]);
```

Blade hiển thị dữ liệu:

```blade
@foreach ($stories as $story)
    <h3>{{ $story->title }}</h3>
@endforeach
```

Frontend không truy vấn MySQL trực tiếp.

## 2. Trách nhiệm Frontend

- Xây dựng giao diện Blade.
- HTML, CSS, Bootstrap 5, JavaScript.
- Responsive.
- Thành phần giao diện dùng chung.
- Hiển thị dữ liệu Backend cung cấp.
- Gửi biểu mẫu đến Route đã thống nhất.
- Không tự ý quyết định cấu trúc Database.
- Không tự ý thay đổi quy tắc nghiệp vụ.
- Không tự quyết định quyền truy cập.

## 3. Trách nhiệm Backend - Database

- Thiết kế Database.
- Quản lý Migration.
- Quản lý Model và quan hệ Eloquent.
- Route và Controller.
- Nghiệp vụ.
- Validation phía máy chủ.
- Authentication và Authorization.
- Xử lý truy vấn Database.
- Cung cấp dữ liệu cho View.
- Định nghĩa hợp đồng giao tiếp với Frontend.

## 4. Quy tắc phối hợp

Backend - Database là nguồn quyết định cuối cùng về:

- Cấu trúc dữ liệu.
- Tên trường.
- Quan hệ dữ liệu.
- Trạng thái nghiệp vụ.
- Quy tắc phân quyền.
- Quy trình xử lý.
- Cách thức Backend cung cấp dữ liệu.

Frontend có thể đề xuất thay đổi nhưng không tự ý triển khai khác với quyết định đã thống nhất.

---

# VI. QUY ƯỚC API – TRẠNG THÁI CHỐT

**Chưa có hợp đồng API REST chính thức được thống nhất.**

Kiến trúc hiện tại sử dụng Laravel Full-stack MVC và Blade, do đó không mặc định toàn bộ website phải giao tiếp qua REST API.

Trong giai đoạn Frontend thiết kế giao diện tĩnh:

- Không gọi API.
- Không kết nối Database.
- Không cần endpoint thật.
- Không cần JSON response thật.
- Có thể sử dụng dữ liệu giả lập.

Khi chuyển sang giai đoạn kết nối Backend, nhóm sẽ quyết định cụ thể:

1. Chức năng nào sử dụng Route web và Blade.
2. Chức năng nào thực sự cần API.
3. Quy tắc đặt tên endpoint.
4. HTTP methods.
5. Định dạng JSON request/response nếu có.
6. Cấu trúc validation errors.
7. HTTP status codes.
8. Cách xác thực và phân quyền.
9. Cách xử lý phân trang và tìm kiếm.
10. Cách xử lý lỗi và thông báo.

Không tự ý đặt ra các endpoint `/api/...`, JSON schema, response envelope hoặc quy ước status code trước khi nhóm trưởng xác nhận.

---

# VII. TIẾN ĐỘ VÀ TRẠNG THÁI HIỆN TẠI

| Hạng mục | Trạng thái |
|---|---|
| Kiến trúc Full-stack MVC | Đã chốt |
| Công nghệ Backend | Đã chốt |
| Công nghệ Frontend | Đã chốt |
| Thiết kế 13 bảng | Đã thực hiện |
| Migration | Đã hoàn thành |
| Chạy Database | Đã thực hiện |
| 12 Model | Đã tạo |
| Quan hệ Eloquent | Đang triển khai |
| Controller | Chưa hoàn thành |
| Route | Chưa chốt đầy đủ |
| Nghiệp vụ | Chưa hoàn thành |
| REST API contract | Chưa chốt |
| Frontend giao diện tĩnh | Đã chốt phạm vi triển khai |

# VIII. THỨ TỰ TRIỂN KHAI TIẾP THEO

Backend - Database:

1. Hoàn thành quan hệ Eloquent.
2. Kiểm tra các Model và quan hệ.
3. Xây dựng nghiệp vụ cốt lõi.
4. Xây dựng Controller.
5. Xây dựng Route.
6. Thống nhất hợp đồng giao tiếp với Frontend.
7. Kết nối giao diện với dữ liệu thật.
8. Kiểm thử toàn hệ thống.

Frontend:

1. Chỉ thiết kế nhóm Người đọc trong giai đoạn đầu.
2. Dark Theme.
3. Desktop trước, responsive Mobile.
4. Laravel Blade, Bootstrap 5, CSS và JavaScript thuần.
5. Sử dụng dữ liệu giả lập.
6. Không kết nối Backend hoặc Database trong giai đoạn thiết kế.
7. Chỉ chuyển sang kết nối chức năng khi giao diện được nhóm trưởng duyệt.

---

# IX. NGUYÊN TẮC ĐỒNG BỘ AI

1. Tài liệu này là nguồn kiến trúc và Database dùng để đồng bộ các cuộc trò chuyện AI.
2. Backend - Database là nguồn quyết định cuối cùng về dữ liệu và nghiệp vụ.
3. Frontend phải tuân thủ cấu trúc và hợp đồng do Backend cung cấp.
4. Không tự suy diễn những nội dung chưa được chốt.
5. Khi phát hiện mâu thuẫn giữa tài liệu, code, migration hoặc hướng dẫn AI, phải báo lại nhóm trưởng.
6. Không tự sửa quyết định nền tảng nếu chưa có xác nhận.
7. Khi có thay đổi được nhóm trưởng duyệt, phải cập nhật tài liệu nguồn để các cuộc trò chuyện cùng sử dụng một phiên bản.

**Kết luận:** AoiBara sử dụng Laravel Full-stack MVC, MySQL, Eloquent và Blade. Database gồm 13 bảng chính, 12 Model đã được tạo. Backend đang tiếp tục hoàn thiện quan hệ Eloquent và các tầng nghiệp vụ. Frontend hiện chỉ được triển khai giao diện tĩnh theo phạm vi đã chốt. API contract sẽ được thống nhất ở giai đoạn tích hợp, không tự ý suy diễn trước.
