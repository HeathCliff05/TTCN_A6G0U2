# AOIBARA – TÀI LIỆU DỰ ÁN

**Mục đích:** Điểm bắt đầu để thành viên và AI đọc, hiểu và làm việc thống nhất trên dự án AoiBara.

---

## 1. Bắt buộc đọc trước khi làm việc

Trước khi viết code, chỉnh sửa file hoặc đưa ra quyết định liên quan đến AoiBara, hãy đọc:

1. [`PROJECT_MASTER.md`](PROJECT_MASTER.md) – Tổng quan dự án, kiến trúc, phạm vi, trách nhiệm và nguyên tắc phối hợp.
2. Tài liệu chuyên trách theo nhiệm vụ:
   - [`FRONTEND_SPEC.md`](FRONTEND_SPEC.md) – Khi làm giao diện Frontend.
   - [`BACKEND_DATABASE.md`](BACKEND_DATABASE.md) – Khi làm Backend, Database, Model, Migration, Eloquent hoặc nghiệp vụ.

Không chỉ đọc README rồi tự triển khai. README là trang điều hướng; tài liệu chuyên trách mới chứa các quy định chi tiết.

## 2. Chọn tài liệu theo nhiệm vụ

| Nhiệm vụ | Tài liệu phải đọc |
|---|---|
| Công việc tổng quan, phối hợp nhóm | `PROJECT_MASTER.md` |
| Blade, HTML, CSS, Bootstrap, JavaScript, giao diện Reader | `FRONTEND_SPEC.md` và `PROJECT_MASTER.md` |
| MySQL, bảng, trường, khóa, Migration | `BACKEND_DATABASE.md` và `PROJECT_MASTER.md` |
| Model, Eloquent, Controller, Route, nghiệp vụ | `BACKEND_DATABASE.md` và `PROJECT_MASTER.md` |
| Tích hợp Frontend - Backend | Cả `FRONTEND_SPEC.md`, `BACKEND_DATABASE.md` và `PROJECT_MASTER.md` |
| Kiểm tra tiến độ | `CURRENT_STATUS.md` nếu file đã được tạo và cập nhật |
| Xác minh quyết định cũ | `DECISION_LOG.md` nếu file đã được tạo và cập nhật |

## 3. Thứ tự ưu tiên khi có mâu thuẫn

Khi tài liệu, mã nguồn hoặc yêu cầu mới có nội dung không thống nhất:

1. Không tự chọn một phương án và triển khai ngay.
2. Chỉ rõ nội dung nào đang mâu thuẫn, nêu tên file và phần liên quan.
3. Phân biệt quyết định đã chốt với nội dung đang triển khai hoặc chưa chốt.
4. Báo nhóm trưởng Backend - Database đối với kiến trúc, Database, dữ liệu và nghiệp vụ.
5. Chờ xác nhận trước khi thay đổi quyết định nền tảng.

Backend - Database là bên quyết định cuối cùng về kiến trúc, cấu trúc dữ liệu và nghiệp vụ hệ thống. Frontend có thể đề xuất nhưng không tự ý thay đổi các nội dung thuộc quyền quyết định đó.

## 4. Các nguyên tắc không được vi phạm

- AoiBara sử dụng Laravel Full-stack MVC; Frontend và Backend cùng nằm trong một dự án Laravel.
- Không tự ý tách thành dự án Frontend độc lập.
- Không tự ý đưa React, Vue, Angular, Next.js hoặc Tailwind CSS vào phạm vi Frontend đợt 1.
- Frontend không truy cập MySQL trực tiếp.
- Không tự ý sửa Model, Migration hoặc Database khi đang làm nhiệm vụ Frontend.
- Không tự đặt tên trường dữ liệu chính thức hoặc tự quyết định trạng thái nghiệp vụ.
- Không tự tạo API endpoint, JSON schema hoặc REST API contract khi nhóm chưa thống nhất.
- Phân biệt dữ liệu giả lập với dữ liệu thật.
- Không mô tả tính năng, tiến độ hoặc thành phần chưa hoàn thành như thể đã hoàn thành.
- Không tự suy diễn nội dung được ghi là chưa chốt thành quy định chính thức.
- Không đưa `.env`, mật khẩu, token, thông tin kết nối thật hoặc dữ liệu cá nhân vào repository.

## 5. Phạm vi Frontend đợt 1

Frontend đợt 1 chỉ triển khai giao diện nhóm Người đọc:

1. Trang chủ.
2. Danh sách truyện.
3. Chi tiết truyện.
4. Đọc chương.
5. Đăng nhập và đăng ký.
6. Trang cá nhân và tủ sách.

Giao diện dùng Dark Theme, Desktop-first và Responsive Mobile. Sử dụng Laravel Blade, HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, Bootstrap Icons và Vite.

Trong giai đoạn này, Frontend dùng dữ liệu giả lập, chưa kết nối Backend hoặc Database và chưa xử lý nghiệp vụ thực tế. Phải hoàn thiện layout chung, Header, Footer và trang chủ để nhóm trưởng duyệt trước khi triển khai các trang còn lại.

Chi tiết và tiêu chí nghiệm thu nằm trong `FRONTEND_SPEC.md`.

## 6. Trạng thái API

Tài liệu nguồn hiện xác nhận **chưa có hợp đồng REST API chính thức**. Kiến trúc hiện tại là Laravel Full-stack MVC với Blade; không mặc định toàn bộ website phải giao tiếp qua REST API.

Khi tích hợp, chỉ sử dụng cách truyền dữ liệu, Route hoặc API sau khi Backend và Frontend thống nhất.

## 7. Quy tắc cập nhật tài liệu

Khi có thay đổi được phê duyệt:

1. Cập nhật tài liệu chuyên trách tương ứng.
2. Cập nhật `PROJECT_MASTER.md` nếu thay đổi ảnh hưởng đến tổng quan.
3. Ghi quyết định vào `DECISION_LOG.md` khi file này đã được tạo.
4. Cập nhật `CURRENT_STATUS.md` khi tiến độ thay đổi.
5. Commit và push các thay đổi tài liệu lên repository để các phiên làm việc AI có thể đọc cùng một phiên bản.

Các cuộc trò chuyện AI không tự động đồng bộ với nhau. AI chỉ có thể căn cứ vào phiên bản tài liệu mà nó được cung cấp hoặc có quyền truy cập.

## 8. Danh sách tài liệu

| File | Trạng thái | Vai trò |
|---|---|---|
| `README.md` | Đã tạo | Hướng dẫn đọc tài liệu |
| `PROJECT_MASTER.md` | Đã tạo | Tổng quan dự án |
| `FRONTEND_SPEC.md` | Đã tạo theo chỉ thị Frontend đợt 1 | Quy định triển khai Frontend |
| `BACKEND_DATABASE.md` | Đã tạo từ tài liệu nguồn Backend - Database | Kiến trúc và Database |
| `DECISION_LOG.md` | Chưa tạo | Nhật ký quyết định được phê duyệt |
| `CURRENT_STATUS.md` | Chưa tạo | Trạng thái tiến độ hiện tại |

`API_CONTRACT.md` chưa được tạo vì hợp đồng API chưa được thống nhất.

---

**Chỉ thị cho AI:** Hãy đọc README này và các tài liệu liên quan trước khi thực hiện công việc. Tuân thủ quyết định đã chốt, không tự suy diễn nội dung chưa chốt, không vượt phạm vi nhiệm vụ và phải báo rõ khi thiếu thông tin hoặc phát hiện mâu thuẫn.
