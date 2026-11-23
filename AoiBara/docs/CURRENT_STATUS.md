# AOIBARA – CURRENT STATUS

**Mục đích:** Theo dõi trạng thái triển khai thực tế của AoiBara tại thời điểm cập nhật tài liệu.  
**Nguyên tắc:** Chỉ ghi trạng thái có căn cứ. Không tự đánh dấu hoàn thành nếu chưa có xác nhận hoặc bằng chứng.

---

## 1. Quy ước trạng thái

| Trạng thái | Ý nghĩa |
|---|---|
| `DONE` | Đã hoàn thành và có xác nhận |
| `IN_PROGRESS` | Đang triển khai |
| `NOT_STARTED` | Đã xác nhận chưa bắt đầu |
| `PENDING` | Đang chờ quyết định, đầu vào hoặc phê duyệt |
| `UNKNOWN` | Chưa có đủ thông tin để xác định |

Không dùng `UNKNOWN` thay cho `NOT_STARTED`. Nếu tài liệu nguồn không nói rõ tiến độ, phải ghi `UNKNOWN`.

## 2. Tổng quan trạng thái

| Hạng mục | Trạng thái | Ghi chú |
|---|---|---|
| Kiến trúc Laravel Full-stack MVC | `DONE` | Đã chốt |
| Công nghệ nền tảng | `DONE` | Đã chốt trong tài liệu nguồn |
| Thiết kế 13 bảng Database | `DONE` | Đã thực hiện |
| Migration | `DONE` | Đã hoàn thành |
| Database | `DONE` | Đã chạy `migrate:fresh` thành công sau khi chỉnh sửa |
| 12 Model | `DONE` | Đã tạo |
| Quan hệ Eloquent | `IN_PROGRESS` | Đang triển khai theo tài liệu Backend - Database |
| Controller | `IN_PROGRESS` | Tài liệu nguồn ghi chưa triển khai đầy đủ |
| Route | `PENDING` | Chưa chốt hợp đồng hoàn chỉnh |
| Nghiệp vụ Backend | `IN_PROGRESS` | Chưa triển khai đầy đủ |
| REST API contract | `PENDING` | Chưa có hợp đồng chính thức |
| Phạm vi Frontend đợt 1 | `DONE` | Đã chốt phạm vi triển khai |
| Triển khai giao diện Frontend | `UNKNOWN` | Chưa có xác nhận tiến độ code giao diện trong các tài liệu nguồn hiện có |
| Bộ tài liệu đồng bộ AI | `IN_PROGRESS` | Đang tạo và đưa các tài liệu vào repository |

## 3. Backend - Database

| Công việc | Trạng thái | Ghi chú |
|---|---|---|
| Kiến trúc Laravel Full-stack MVC | `DONE` | Đã chốt |
| Công nghệ Backend và Database | `DONE` | Laravel 13.11, PHP 8.3.36 x64, MySQL, Eloquent |
| Thiết kế Database 13 bảng | `DONE` | Đã thực hiện |
| Migration | `DONE` | Đã hoàn thành |
| Chạy Database | `DONE` | Đã chạy migrate:fresh thành công sau khi chỉnh sửa |
| Tạo 12 Model | `DONE` | Đã tạo đủ |
| Quan hệ Eloquent | `IN_PROGRESS` | Đang triển khai |
| Kiểm tra Model và quan hệ | `UNKNOWN` | Chưa có xác nhận hoàn tất |
| Nghiệp vụ cốt lõi | `IN_PROGRESS` | Chưa hoàn thành |
| Controller | `IN_PROGRESS` | Chưa triển khai đầy đủ |
| Route | `PENDING` | Chưa chốt đầy đủ |
| Hợp đồng giao tiếp Frontend - Backend | `PENDING` | Chưa thống nhất |
| Tích hợp giao diện với dữ liệu thật | `PENDING` | Chờ giao diện và hợp đồng giao tiếp được thống nhất |

### Các lưu ý Backend

- Database có 13 bảng chính.
- Có 12 Model; không bắt buộc tạo Model riêng cho bảng pivot `story_genre` nếu sử dụng `belongsToMany`.
- Tên trường lượt xem chính thức trong tài liệu là `chapters.views_count`, không phải `view_count`.
- Các giá trị chuỗi chính thức của `users.role`, trạng thái và loại giao dịch chưa được chốt đầy đủ.
- Không tự tạo endpoint hoặc REST API contract khi chưa được thống nhất.

Nguồn: `BACKEND_DATABASE.md`, các phần II, III, VI, VII và VIII.

## 4. Frontend

| Công việc | Trạng thái | Ghi chú |
|---|---|---|
| Phạm vi Reader Frontend đợt 1 | `DONE` | Đã chốt 6 nhóm trang |
| Công nghệ Frontend | `DONE` | Blade, Bootstrap 5, CSS3, Vanilla JavaScript, Bootstrap Icons, Vite |
| Quy chuẩn Dark Theme | `DONE` | Đã có bảng màu nền tảng |
| Quy chuẩn Desktop-first và Responsive Mobile | `DONE` | Đã chốt |
| Quy định dữ liệu giả lập | `DONE` | Đã chốt |
| Layout chung | `UNKNOWN` | Chưa có xác nhận tiến độ triển khai |
| Header và Footer | `UNKNOWN` | Chưa có xác nhận tiến độ triển khai |
| Trang chủ | `UNKNOWN` | Chưa có xác nhận tiến độ triển khai hoặc duyệt |
| Các trang Reader còn lại | `PENDING` | Chỉ triển khai sau khi trang chủ được nhóm trưởng duyệt |
| Kiểm thử Responsive | `PENDING` | Thuộc giai đoạn kiểm tra sau triển khai |
| Nghiệm thu Frontend đợt 1 | `PENDING` | Chưa có xác nhận nghiệm thu |

### Thứ tự triển khai Frontend đã chốt

1. Xây dựng layout chung Dark Theme.
2. Hoàn thiện Header và Footer.
3. Thiết kế trang chủ.
4. Chạy website Laravel và gửi nhóm trưởng duyệt.
5. Chỉ sau khi trang chủ được duyệt mới triển khai các trang còn lại.
6. Hoàn thiện Responsive.
7. Kiểm tra và bàn giao.

Nguồn: `FRONTEND_SPEC.md`, phần 10, 11 và 12.

## 5. Tài liệu đồng bộ AI

| Tài liệu | Trạng thái | Ghi chú |
|---|---|---|
| `README.md` | `DONE` | Đã tạo |
| `PROJECT_MASTER.md` | `DONE` | Đã tạo |
| `FRONTEND_SPEC.md` | `DONE` | Đã soạn theo chỉ thị Frontend đợt 1 |
| `BACKEND_DATABASE.md` | `DONE` | Đã định dạng lại từ tài liệu nguồn |
| `DECISION_LOG.md` | `DONE` | Đã tổng hợp quyết định và nội dung chưa chốt |
| `CURRENT_STATUS.md` | `DONE` | File trạng thái hiện tại |
| `API_CONTRACT.md` | `PENDING` | Chưa tạo vì API contract chưa được thống nhất |

`DONE` ở mục tài liệu chỉ có nghĩa là file đã được tạo trong quá trình chuẩn bị tài liệu; không khẳng định các file đã được commit hoặc push lên GitHub.

## 6. Việc tiếp theo

### Backend - Database

1. Hoàn thành quan hệ Eloquent.
2. Kiểm tra Model và quan hệ.
3. Xây dựng nghiệp vụ cốt lõi.
4. Xây dựng Controller.
5. Hoàn thiện và thống nhất Route.
6. Thống nhất hợp đồng giao tiếp với Frontend.
7. Kết nối giao diện với dữ liệu thật.
8. Kiểm thử toàn hệ thống.

### Frontend

1. Xây dựng layout chung Dark Theme.
2. Hoàn thiện Header và Footer.
3. Làm trang chủ.
4. Chạy trên Laravel và gửi nhóm trưởng duyệt.
5. Sau khi được duyệt, triển khai các trang Reader còn lại.
6. Hoàn thiện Responsive, kiểm tra và bàn giao.

### Đồng bộ tài liệu

1. Đưa các file tài liệu vào `AoiBara/docs/`.
2. Kiểm tra tên file và liên kết trong README.
3. Kiểm tra không có thông tin bí mật trước khi commit.
4. Commit và push lên repository.
5. Cập nhật file này khi có thay đổi tiến độ được xác nhận.

## 7. Lịch sử cập nhật

| Phiên bản | Nội dung |
|---|---|
| 1.0 | Tạo trạng thái ban đầu dựa trên `BACKEND_DATABASE.md`, `FRONTEND_SPEC.md` và tiến độ tạo bộ tài liệu đồng bộ AI |

**Lưu ý:** Đây là ảnh chụp trạng thái tại thời điểm cập nhật, không phải dữ liệu tiến độ tự động. Khi có xác nhận mới từ nhóm, cần cập nhật trạng thái tương ứng và ghi lại thay đổi.
