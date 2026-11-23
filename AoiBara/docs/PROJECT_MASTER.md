# AOIBARA – PROJECT MASTER

**Tên dự án:** AoiBara  
**Loại tài liệu:** Tài liệu tổng quan và điều phối dự án  
**Trạng thái:** APPROVED – Tổng hợp từ các tài liệu nguồn hiện có  
**Phạm vi:** Toàn bộ dự án AoiBara  
**Ngôn ngữ tài liệu:** Tiếng Việt

---

## 1. Mục đích tài liệu

Tài liệu này cung cấp bối cảnh chung để AI và thành viên tham gia dự án hiểu thống nhất về AoiBara, kiến trúc, phạm vi triển khai, trách nhiệm các nhóm và cách sử dụng tài liệu.

Đây là tài liệu tổng quan. Các quyết định kỹ thuật chi tiết phải được tra cứu trong tài liệu chuyên trách tương ứng, không dùng bản tổng quan này để thay thế chúng.

## 2. Tổng quan dự án

AoiBara là website đọc truyện được xây dựng trên nền tảng Laravel Full-stack MVC.

Frontend và Backend nằm trong cùng một dự án Laravel, không tách thành hai dự án độc lập.

Hệ thống sử dụng MySQL để lưu trữ dữ liệu và Laravel Eloquent ORM để tương tác với Database. Giao diện được xây dựng bằng Laravel Blade.

## 3. Công nghệ chính thức

| Thành phần | Công nghệ |
|---|---|
| Kiến trúc | Laravel Full-stack MVC |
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
| Quản lý mã nguồn | Git / GitHub |
| Môi trường phát triển | Laragon Full trên Windows 11 |

Không triển khai React, Vue, Angular hoặc Next.js thành một dự án Frontend độc lập trong kiến trúc hiện tại. Không sử dụng Tailwind CSS cho phạm vi Frontend đợt 1.

## 4. Kiến trúc hệ thống

Mô hình xử lý tổng quát:

```text
Browser → Route → Controller → Model → MySQL
                         ↓
                    Blade View
                         ↓
                      Browser
```

Trách nhiệm các thành phần:

- **Route:** Định tuyến yêu cầu.
- **Controller:** Tiếp nhận yêu cầu, xử lý nghiệp vụ, tương tác Model và trả kết quả.
- **Model:** Đại diện dữ liệu và tương tác Database thông qua Eloquent ORM.
- **Blade View:** Hiển thị giao diện.
- **Middleware:** Kiểm soát yêu cầu và quyền truy cập.
- **MySQL:** Lưu trữ dữ liệu hệ thống.

Frontend không truy cập trực tiếp MySQL. Khi tích hợp dữ liệu thật, Backend cung cấp dữ liệu thông qua cơ chế truyền dữ liệu của Laravel. Không mặc định toàn bộ website phải sử dụng REST API.

## 5. Phạm vi sản phẩm

### 5.1. Nhóm Người đọc – phạm vi Frontend đợt 1

Frontend đợt 1 chỉ triển khai nhóm Người đọc, gồm 6 nhóm trang:

1. Trang chủ.
2. Danh sách truyện.
3. Chi tiết truyện.
4. Đọc chương.
5. Đăng nhập và đăng ký.
6. Trang cá nhân và tủ sách.

Giao diện sử dụng Dark Theme, thiết kế Desktop trước và hỗ trợ Responsive Mobile.

Trong đợt này, website hiển thị dữ liệu giả lập, có thể điều hướng giữa các trang mẫu nhưng chưa kết nối Backend hoặc Database và chưa xử lý nghiệp vụ thực tế.

Không triển khai giao diện Quản trị viên, Tác giả hoặc các nhóm người dùng khác trong phạm vi Frontend đợt 1.

### 5.2. Phạm vi Backend - Database

Backend - Database phụ trách thiết kế và quản lý Database, Migration, Model, quan hệ Eloquent, Route, Controller, nghiệp vụ, validation, authentication, authorization và cơ chế cung cấp dữ liệu cho View.

Thông tin chi tiết về cấu trúc Database và tiến độ Backend được quy định trong `BACKEND_DATABASE.md`.

## 6. Ranh giới trách nhiệm và quyền quyết định

### 6.1. Backend - Database

Backend - Database chịu trách nhiệm và có quyền quyết định cuối cùng đối với:

- Kiến trúc Backend.
- Cấu trúc Database, bảng, trường và khóa.
- Migration, Model và quan hệ Eloquent.
- Trạng thái và quy tắc nghiệp vụ.
- Quy tắc phân quyền.
- Route, Controller và cách Backend cung cấp dữ liệu.
- Hợp đồng giao tiếp giữa Frontend và Backend.

### 6.2. Frontend

Frontend chịu trách nhiệm:

- Xây dựng giao diện Laravel Blade.
- HTML, CSS, Bootstrap 5 và JavaScript thuần.
- Responsive và thành phần giao diện dùng chung.
- Hiển thị dữ liệu giả lập trong giai đoạn giao diện tĩnh.
- Sau khi được thống nhất, hiển thị dữ liệu do Backend cung cấp.

Frontend có thể đề xuất thay đổi nhưng không tự ý thay đổi cấu trúc dữ liệu, nghiệp vụ hoặc kiến trúc Backend.

### 6.3. Nguyên tắc phối hợp

- Frontend và Backend cùng làm việc trong một dự án Laravel.
- Frontend không truy vấn MySQL trực tiếp.
- Frontend không tự sửa Model, Migration hoặc Database.
- Frontend không tự đặt tên trường dữ liệu chính thức.
- Frontend không tự xây dựng API hoặc tự quyết định quyền truy cập.
- Khi cần dữ liệu thật, Frontend phải chờ Backend cung cấp cấu trúc dữ liệu và cách truyền dữ liệu.
- Khi phát hiện xung đột hoặc cần thay đổi quyết định kỹ thuật, phải báo nhóm trưởng Backend - Database để xem xét và quyết định.

## 7. Trạng thái triển khai đã được ghi nhận

| Hạng mục | Trạng thái theo tài liệu nguồn |
|---|---|
| Kiến trúc Laravel Full-stack MVC | Đã chốt |
| Công nghệ chính | Đã chốt |
| Thiết kế 13 bảng Database | Đã thực hiện |
| Migration | Đã hoàn thành |
| Database | Đã chạy migrate:fresh thành công sau khi chỉnh sửa |
| 12 Model | Đã tạo |
| Quan hệ Eloquent | Đang triển khai |
| Controller | Chưa hoàn thành |
| Route | Chưa chốt đầy đủ |
| Nghiệp vụ | Chưa hoàn thành |
| REST API contract | Chưa chốt |
| Phạm vi Frontend giao diện tĩnh đợt 1 | Đã chốt |

Trạng thái trên phản ánh thời điểm của tài liệu Backend - Database được cung cấp. Khi tiến độ thực tế thay đổi, phải cập nhật `CURRENT_STATUS.md` và tài liệu nguồn liên quan.

## 8. Quy tắc triển khai Frontend đợt 1

Thứ tự triển khai bắt buộc:

1. Xây dựng layout chung Dark Theme.
2. Hoàn thiện Header và Footer.
3. Thiết kế trang chủ.
4. Chạy website Laravel và gửi nhóm trưởng duyệt.
5. Chỉ sau khi trang chủ được duyệt mới triển khai các trang còn lại.
6. Hoàn thiện Responsive.
7. Kiểm tra và bàn giao website giao diện tĩnh.

Không triển khai đồng loạt tất cả các trang ngay từ đầu. Frontend được phép triển khai độc lập, không cần chờ Backend hoàn thành quan hệ 12 Model.

## 9. Quy tắc về dữ liệu và API

Trong giai đoạn Frontend giao diện tĩnh:

- Được phép dùng dữ liệu giả lập.
- Dữ liệu giả lập phải được quản lý tách biệt để thuận tiện thay thế bằng dữ liệu thật.
- Không truy vấn MySQL.
- Không sửa Database.
- Không tạo Model mới để phục vụ dữ liệu giả lập.
- Không gọi API hoặc tự tạo endpoint thật.
- Không tự quyết định trạng thái nghiệp vụ chính thức.

**API REST chưa có hợp đồng chính thức.** Khi tích hợp, nhóm sẽ thống nhất chức năng nào dùng Route web và Blade, chức năng nào thực sự cần API, cùng các quy ước request/response, validation, status code và xác thực nếu có.

Không tự suy diễn endpoint, JSON schema hoặc response format thành quy định chính thức.

## 10. Quy tắc dành cho AI

Mọi AI tham gia dự án phải tuân thủ các nguyên tắc sau:

1. Đọc `README.md` trong thư mục `docs/` trước khi thực hiện công việc liên quan đến AoiBara.
2. Đọc tài liệu chuyên trách phù hợp với nhiệm vụ:
   - Frontend: `FRONTEND_SPEC.md`.
   - Backend và Database: `BACKEND_DATABASE.md`.
   - Tổng quan và nguyên tắc phối hợp: `PROJECT_MASTER.md`.
3. Không tự suy diễn nội dung đang ở trạng thái chưa chốt thành quyết định chính thức.
4. Không tự ý thay đổi kiến trúc, Database, Model, Migration, nghiệp vụ hoặc quy ước giao tiếp.
5. Không tự tạo API contract khi nhóm chưa thống nhất.
6. Phân biệt dữ liệu giả lập với dữ liệu thật.
7. Khi tài liệu không cung cấp đủ thông tin, phải nêu rõ phần còn thiếu và hỏi người phụ trách; không tự bịa thông tin.
8. Khi phát hiện mâu thuẫn giữa tài liệu, mã nguồn, Migration hoặc yêu cầu mới, phải chỉ rõ mâu thuẫn và chờ xác nhận của người có thẩm quyền.
9. Khi có quyết định mới được phê duyệt, cập nhật tài liệu nguồn liên quan và nhật ký quyết định.
10. Không đưa mật khẩu, token, thông tin kết nối thật, dữ liệu cá nhân hoặc bí mật vào tài liệu hay repository công khai.

## 11. Hệ thống tài liệu

| Tài liệu | Vai trò |
|---|---|
| `README.md` | Hướng dẫn AI đọc và sử dụng bộ tài liệu |
| `PROJECT_MASTER.md` | Tổng quan dự án và nguyên tắc điều phối |
| `FRONTEND_SPEC.md` | Chỉ thị triển khai Frontend đợt 1 |
| `BACKEND_DATABASE.md` | Nguồn kiến trúc Backend và Database |
| `DECISION_LOG.md` | Nhật ký các quyết định được phê duyệt |
| `CURRENT_STATUS.md` | Trạng thái và tiến độ hiện tại |

`API_CONTRACT.md` chưa được tạo vì hợp đồng API REST chưa được thống nhất. Chỉ bổ sung khi có quyết định chính thức.

## 12. Nguyên tắc cập nhật tài liệu

- Không sửa nội dung quyết định đã chốt chỉ để làm cho tài liệu có vẻ nhất quán.
- Mọi thay đổi kỹ thuật phải có xác nhận từ người có thẩm quyền.
- Cập nhật tài liệu chuyên trách trước, sau đó cập nhật `PROJECT_MASTER.md` nếu thay đổi ảnh hưởng đến tổng quan.
- Ghi quyết định mới vào `DECISION_LOG.md`.
- Cập nhật tiến độ thực tế trong `CURRENT_STATUS.md`.
- Các AI phải sử dụng phiên bản tài liệu mới nhất trong repository; không giả định các cuộc trò chuyện tự động đồng bộ với nhau.

---

**Nguyên tắc cốt lõi:** Tài liệu nguồn và quyết định đã được phê duyệt là căn cứ làm việc. AI có nhiệm vụ hỗ trợ triển khai đúng phạm vi, phát hiện mâu thuẫn và đề xuất giải pháp; AI không có quyền tự thay đổi quyết định kiến trúc, dữ liệu hoặc nghiệp vụ của dự án.
