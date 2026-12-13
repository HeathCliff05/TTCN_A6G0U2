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

- **Trạng thái:** `DEPRECATED`
- **Phạm vi:** Frontend đợt 1
- **Quyết định:** Chỉ triển khai 6 nhóm trang: Trang chủ; Danh sách truyện; Chi tiết truyện; Đọc chương; Đăng nhập và đăng ký; Trang cá nhân và tủ sách. Không triển khai giao diện Quản trị viên, Tác giả hoặc nhóm người dùng khác trong đợt này.
- **Căn cứ:** `FRONTEND_SPEC.md`, phần 3.
- **Thay thế:** DEC-018 xác nhận Frontend phụ trách toàn bộ giao diện.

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

---

## 6. Cập nhật theo văn bản bàn giao trung tâm v1.0 – 30/11/2026

Văn bản nguồn: [`AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md`](AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md). Các quyết định dưới đây bổ sung và thay thế nội dung cũ khi có xung đột. Các mục DEC-001 đến DEC-010 vẫn có hiệu lực nếu không mâu thuẫn với phần này. Những báo cáo trạng thái cũ ở mục 4 chỉ là ghi nhận lịch sử, không chứng minh trạng thái repository hiện tại.

### DEC-011 – Vai trò và quyền quyết định

- **Trạng thái:** `APPROVED`
- **Quyết định:** Nhóm trưởng Backend-Database quyết định nghiệp vụ, kiến trúc, thiết kế dữ liệu và quy ước API. Frontend triển khai theo nội dung thống nhất; không tự đổi các quyết định này.

### DEC-012 – Tác nhân và vai trò quản trị

- **Trạng thái:** `APPROVED`
- **Quyết định:** Tác nhân người dùng gồm Khách, Người đọc, Quản trị viên; Cổng thanh toán là hệ thống bên ngoài. Không có Author/Tác giả hoặc Super Admin. Chỉ có một cấp Admin, Admin quản lý nội dung trực tiếp, không có quy trình duyệt truyện.
- **Thay thế:** Các phần cũ coi Tác giả, yêu cầu đăng ký tác giả hoặc quy trình duyệt tác giả/chương/truyện là nghiệp vụ hiện hành.

### DEC-013 – Nghiệp vụ xu, thanh toán, VIP và bình luận

- **Trạng thái:** `APPROVED`
- **Quyết định:** Áp dụng đầy đủ luồng xu/thanh toán phía máy chủ, chống cộng xu trùng, snapshot giá/số xu của đơn nạp, cộng xu thủ công có lý do và người thực hiện trong transaction; mở khóa VIP phải cập nhật xu, giao dịch và quyền nhất quán. Bình luận gắn với trang chi tiết truyện, Người đọc xóa bình luận của mình, Admin xử lý bình luận vi phạm. Quy tắc đầy đủ nằm trong văn bản bàn giao trung tâm.
- **Thay thế:** Mô tả cũ rằng hệ thống chỉ mô phỏng nạp coin hoặc bỏ qua tích hợp thanh toán thật.

### DEC-014 – Database là giai đoạn tiếp theo (đã được cập nhật)

- **Trạng thái:** `APPROVED`
- **Quyết định:** Giai đoạn tiếp theo được xác định là phân tích và thiết kế Database theo quy trình trong văn bản trung tâm.
- **Ghi chú:** Quyết định này được cụ thể hóa và thay thế về cách thực hiện bởi `DEC-016`: bỏ Database cũ và thiết kế lại từ đầu.

### DEC-015 – Hợp đồng giao tiếp trước tích hợp

- **Trạng thái:** `APPROVED`
- **Quyết định:** Frontend chỉ tích hợp sau khi hợp đồng giao tiếp đủ rõ và được thống nhất. Laravel Full-stack MVC/Blade vẫn là kiến trúc; chưa chốt chức năng nào dùng web routes/Blade hay API. Không mặc định REST cho toàn hệ thống.

## 7. Cập nhật quyết định bổ sung từ nhóm trưởng

### DEC-016 – Thiết kế lại Database từ đầu

- **Trạng thái:** `APPROVED`
- **Quyết định:** Nhóm trưởng xác nhận Database cũ bỏ rồi và sẽ làm lại Database từ đầu. Schema cũ, 13 bảng, migrations và 12 models trong tài liệu cũ không phải nền tảng của thiết kế mới. Thực hiện phân tích nghiệp vụ, thiết kế thực thể và ERD, rà soát/duyệt rồi mới triển khai migrations.
- **Giới hạn:** Đây là cập nhật tài liệu; chưa xóa hay thay đổi database/repository thật.

## 8. Nội dung còn cần nhóm trưởng xác nhận

### PENDING-004 – Khách trong phạm vi Frontend Reader-only (đã giải quyết)

- **Trạng thái:** `RESOLVED`
- **Kết quả:** Đã được làm rõ trong DEC-018: Frontend phụ trách toàn bộ giao diện của hệ thống, gồm Khách, Người đọc và Admin.

### PENDING-006 – Hợp đồng tích hợp

- **Nội dung:** Với từng chức năng, dùng Laravel web routes/Blade hay API; định dạng, xác thực, lỗi và các quy tắc request cần thống nhất.
- **Lý do:** Điều kiện tích hợp đã chốt nhưng nội dung hợp đồng và lựa chọn giao tiếp cụ thể chưa có.

### PENDING-007 – Thống kê hệ thống

- **Nội dung:** Chỉ số, công thức, bộ lọc thời gian và cách tính thống kê Admin.
- **Lý do:** Nghiệp vụ xem thống kê đã chốt; các chỉ số cụ thể chưa được định nghĩa.

### PENDING-008 – Tên trạng thái và các chi tiết triển khai

- **Nội dung:** Giá trị enum/chuỗi cụ thể, trạng thái đơn nạp dự kiến, quy tắc trạng thái truyện/chương và chi tiết dữ liệu cần dùng.
- **Lý do:** Không suy diễn các giá trị triển khai thành quyết định chính thức; văn bản trung tâm nêu trạng thái đơn nạp là dự kiến và cần trình duyệt nếu thay đổi.

## 9. Quyết định về thứ tự ưu tiên

### DEC-017 – Ưu tiên chức năng chính trước chức năng phụ

- **Trạng thái:** `APPROVED`
- **Quyết định:** Triển khai các luồng chính trước, sau đó mới tới chức năng phụ. Nhóm chính gồm tài khoản/quyền truy cập, tra cứu và đọc truyện; quản trị truyện/chương/thể loại; xu, thanh toán, giao dịch và mở khóa VIP. Nhóm phụ gồm thư viện/theo dõi, lịch sử đọc, thông báo, tùy chỉnh giao diện, bình luận và thống kê Admin.
- **Ghi chú:** Nhóm chức năng này là thứ tự ưu tiên triển khai, không thay đổi nghiệp vụ đã chốt hoặc quyền quyết định của nhóm trưởng.

## 10. Cập nhật phạm vi Frontend

### DEC-018 – Frontend phụ trách toàn bộ giao diện

- **Trạng thái:** `APPROVED`
- **Quyết định:** Frontend xây dựng toàn bộ giao diện cho Khách, Người đọc và Quản trị viên. Có thể hỗ trợ công việc ngoài phạm vi giao diện khi thật sự cần thiết và có phối hợp.
- **Ranh giới:** Frontend không tự quyết nghiệp vụ, phân quyền, Database, kiến trúc Backend hay API. Không có giao diện Author/Tác giả hoặc Super Admin.
- **Thay thế:** DEC-004 và giới hạn Reader-only trong chỉ thị Frontend cũ về phạm vi tổng thể.
