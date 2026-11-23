# AOIBARA – DECISION LOG

**Mục đích:** Ghi lại các quyết định đã được xác nhận trong dự án AoiBara để các thành viên và AI không hiểu sai hoặc tự thay đổi quy định.

**Quy tắc:** Chỉ ghi là `APPROVED` khi tài liệu nguồn xác nhận nội dung đã chốt. Nội dung chưa chốt phải được ghi rõ `PENDING`. Trạng thái triển khai thực tế không tự động được xem là quyết định kiến trúc.

---

## 1. Quy ước trạng thái

| Trạng thái | Ý nghĩa |
|---|---|
| `APPROVED` | Đã được xác nhận, phải tuân thủ |
| `PENDING` | Chưa có quyết định chính thức |
| `PROPOSED` | Mới là đề xuất, chưa được phê duyệt |
| `DEPRECATED` | Quyết định cũ đã bị thay thế |

## 2. Các quyết định đã chốt

### DEC-001 – Sử dụng Laravel Full-stack MVC

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Kiến trúc toàn hệ thống
- **Quyết định:** Frontend và Backend nằm trong cùng một dự án Laravel, không tách thành hai dự án độc lập.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần I.

### DEC-002 – Công nghệ nền tảng

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Toàn hệ thống
- **Quyết định:** Sử dụng Laravel 13.11, PHP 8.3.36 x64, MySQL, Laravel Eloquent, Laravel Blade, HTML5, CSS3, Bootstrap 5, JavaScript thuần và Vite theo bộ công nghệ được ghi trong tài liệu nguồn.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần I; `FRONTEND_SPEC.md`, phần 2.

### DEC-003 – Không tách Frontend thành ứng dụng độc lập

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Kiến trúc Frontend
- **Quyết định:** Không triển khai React, Vue, Angular hoặc Next.js thành dự án Frontend độc lập trong kiến trúc hiện tại. Frontend đợt 1 không sử dụng Tailwind CSS.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần I; `FRONTEND_SPEC.md`, phần 2.

### DEC-004 – Phạm vi Frontend đợt 1 chỉ gồm nhóm Người đọc

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Frontend đợt 1
- **Quyết định:** Chỉ triển khai 6 nhóm trang: Trang chủ; Danh sách truyện; Chi tiết truyện; Đọc chương; Đăng nhập và đăng ký; Trang cá nhân và tủ sách. Không triển khai giao diện Quản trị viên, Tác giả hoặc nhóm người dùng khác trong đợt này.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 3.

### DEC-005 – Frontend đợt 1 sử dụng dữ liệu giả lập

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Frontend đợt 1
- **Quyết định:** Website có giao diện hoàn chỉnh, điều hướng được và hiển thị dữ liệu giả lập; chưa kết nối Backend hoặc Database, không xử lý nghiệp vụ thực tế. Dữ liệu giả lập phải được quản lý tách biệt để thuận tiện thay thế sau này.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 1, 7 và 8.

### DEC-006 – Quy chuẩn giao diện Frontend đợt 1

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Frontend đợt 1
- **Quyết định:** Sử dụng Dark Theme theo bảng màu trong `FRONTEND_SPEC.md`; Desktop là kích thước thiết kế chính và giao diện phải Responsive Mobile. Giao diện đọc chương ưu tiên sự thoải mái khi đọc lâu.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 4 và 5.

### DEC-007 – Không can thiệp Database trong công việc Frontend đợt 1

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Phối hợp Frontend - Backend
- **Quyết định:** Frontend không tự ý chỉnh sửa Model, Migration, Database, tên trường dữ liệu chính thức, nghiệp vụ hoặc quyền truy cập; không tự xây dựng API. Khi cần dữ liệu thật, Frontend phải chờ Backend cung cấp cấu trúc dữ liệu và cách truyền dữ liệu.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 9; `BACKEND_DATABASE.md`, phần V.

### DEC-008 – Backend - Database quyết định cuối cùng về kiến trúc dữ liệu và nghiệp vụ

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Quyền quyết định kỹ thuật
- **Quyết định:** Backend - Database là nguồn quyết định cuối cùng về kiến trúc, cấu trúc dữ liệu, tên trường, quan hệ dữ liệu, trạng thái nghiệp vụ, phân quyền, quy trình xử lý và cách Backend cung cấp dữ liệu. Frontend có thể đề xuất nhưng không tự ý triển khai khác với quyết định đã thống nhất.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 9; `BACKEND_DATABASE.md`, phần V.

### DEC-009 – Triển khai Frontend theo từng giai đoạn và duyệt trang chủ trước

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Quy trình Frontend đợt 1
- **Quyết định:** Bắt đầu bằng layout chung Dark Theme, Header, Footer và trang chủ. Phải chạy website Laravel để nhóm trưởng kiểm tra. Chỉ sau khi trang chủ được duyệt mới triển khai các trang còn lại.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 10 và 12.

### DEC-010 – Chưa mặc định sử dụng REST API

- **Trạng thái:** `APPROVED`
- **Phạm vi:** Kiến trúc giao tiếp
- **Quyết định:** Kiến trúc hiện tại là Laravel Full-stack MVC với Blade; không mặc định toàn bộ website phải giao tiếp qua REST API. Trong giai đoạn giao diện tĩnh không gọi API, không cần endpoint hoặc JSON response thật.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần V và VI.

## 3. Nội dung chưa chốt – không được tự suy diễn

### PENDING-001 – Hợp đồng REST API

- **Trạng thái:** `PENDING`
- **Nội dung chưa chốt:** Endpoint, HTTP methods, JSON request/response, validation errors, HTTP status codes, xác thực, phân quyền, phân trang, tìm kiếm và xử lý lỗi.
- **Nguyên tắc:** Không tự tạo API contract hoặc coi endpoint/JSON schema do AI đề xuất là quy định chính thức.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần VI.

### PENDING-002 – Giá trị chính thức của role và trạng thái

- **Trạng thái:** `PENDING`
- **Nội dung chưa chốt:** Các giá trị chuỗi chính thức cho `users.role`, các trường trạng thái và loại giao dịch.
- **Nguyên tắc:** Không tự tạo ENUM hoặc danh sách giá trị rồi coi đó là quyết định chính thức.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần IV.

### PENDING-003 – Cách thức giao tiếp cụ thể khi tích hợp

- **Trạng thái:** `PENDING`
- **Nội dung chưa chốt:** Chức năng nào sử dụng Route web và Blade, chức năng nào thực sự cần API; cách truyền dữ liệu cụ thể giữa các trang và Backend.
- **Nguyên tắc:** Chờ Backend và Frontend thống nhất trước khi tích hợp.
- **Căn cứ:** `BACKEND_DATABASE.md`, phần V và VI.

## 4. Thông tin tiến độ – không phải quyết định mới

Các nội dung sau là trạng thái triển khai được ghi nhận trong tài liệu Backend - Database, không phải quyết định kiến trúc mới:

- Database có 13 bảng chính; Migration đã hoàn thành và Database đã chạy migrate:fresh thành công sau khi chỉnh sửa.
- Đã tạo 12 Model.
- Quan hệ Eloquent đang triển khai.
- Controller chưa hoàn thành.
- Route chưa chốt đầy đủ.
- Nghiệp vụ chưa hoàn thành.
- REST API contract chưa chốt.

Nguồn chi tiết: `BACKEND_DATABASE.md`, phần II, III và VII.

## 5. Quy tắc cập nhật Decision Log

Khi có quyết định mới:

1. Chỉ ghi nhận sau khi có xác nhận của người có thẩm quyền.
2. Tạo mã quyết định tiếp theo, không dùng lại mã cũ.
3. Ghi rõ nội dung, phạm vi, trạng thái và căn cứ xác nhận.
4. Nếu quyết định mới thay thế quyết định cũ, chuyển quyết định cũ sang `DEPRECATED` và ghi rõ mã quyết định thay thế.
5. Cập nhật tài liệu chuyên trách liên quan.
6. Không xóa lịch sử quyết định chỉ vì nội dung đã thay đổi.

---

**Nguyên tắc:** Decision Log ghi lại quyết định đã được xác nhận; không phải nơi AI tự đưa ra quyết định thay nhóm.
