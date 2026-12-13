# AOIBARA – CURRENT STATUS

**Ngày đối chiếu tài liệu:** 30/11/2026  
**Nguồn nghiệp vụ:** Văn bản bàn giao trung tâm v1.0 và quyết định bổ sung 30/11/2026.  
**Giới hạn:** Gói ZIP chỉ có tài liệu; không có repository ứng dụng để xác minh trạng thái code, migrations, models hoặc giao diện.

## 1. Trạng thái xác nhận được

| Hạng mục | Trạng thái | Ghi chú |
|---|---|---|
| Laravel Full-stack MVC, Blade, MySQL | `APPROVED` | Quyết định kiến trúc; chi tiết phiên bản cũ cần so với repository khi có quyền truy cập |
| Vai trò | `APPROVED` | Khách, Người đọc, một cấp Quản trị viên; Cổng thanh toán ngoài hệ thống |
| Author/Tác giả, Super Admin | `OUT_OF_SCOPE` | Không thuộc hệ thống theo bản bàn giao |
| Quản trị nội dung | `APPROVED` | Admin quản lý trực tiếp, không có quy trình duyệt truyện |
| Frontend giao việc | `APPROVED` | Toàn bộ giao diện Khách, Người đọc và Admin; hỗ trợ ngoài giao diện khi thật sự cần và có phối hợp |
| Hợp đồng trước tích hợp | `REQUIRED_PENDING` | Phải thống nhất trước khi kết nối; nội dung/chọn web hay API chưa chốt |
| Phân tích và thiết kế Database | `REDESIGN_FROM_SCRATCH` | Nhóm trưởng xác nhận bỏ Database cũ và làm lại từ đầu |
| Schema/migrations/models cũ | `DISCARDED_AS_BASELINE` | Không dùng thiết kế cũ 13 bảng/12 models làm nền cho Database mới |
| Code Frontend / Backend | `UNKNOWN` | Không có mã nguồn trong ZIP |
| Thống kê Admin | `APPROVED_SCOPE_DETAILS_PENDING` | Có nghiệp vụ xem thống kê; chỉ số/công thức chưa định nghĩa |

## 2. Các việc cần nhóm trưởng xác nhận

1. **Tích hợp:** Trên từng luồng, dùng web routes/Blade hay API? Cần chốt request, validation, auth, response, lỗi và các bảo đảm xử lý xu/thanh toán.
2. **Thống kê:** Admin cần chỉ số, bộ lọc và công thức nào?
3. **Chi tiết trạng thái:** Xác nhận giá trị role/status và trạng thái đơn nạp dự kiến trước khi triển khai schema/API.

## 3. Quy tắc nghiệp vụ đang áp dụng

- Tài khoản khóa giữ nguyên dữ liệu, xu, giao dịch, thư viện và quyền VIP; Admin không xóa cứng tài khoản theo nghiệp vụ thông thường.
- Truyện/chương ẩn hoặc ngừng phát hành không mở khóa mới; quyền VIP đã mở khóa vẫn được giữ.
- Nạp xu theo gói cố định; xác minh giao dịch ở máy chủ; chống cộng trùng; chỉ cộng khi thanh toán hợp lệ; không dựa vào redirect trình duyệt.
- Cộng xu thủ công có lý do, người thao tác, lịch sử giao dịch và transaction nhất quán.
- Bình luận thuộc trang chi tiết truyện, không thuộc chương. Người đọc xóa bình luận của mình; Admin xem/ẩn/xóa vi phạm.
- Không có nghiệp vụ đăng ký tác giả, gửi truyện hoặc duyệt nội dung.

## 4. Tiến độ triển khai

Thiết kế Database mới chưa bắt đầu trong tài liệu cung cấp; quyết định đã chốt là làm lại từ đầu. Trạng thái code, migration hoặc database vật lý vẫn chưa được kiểm tra vì ZIP chỉ có tài liệu. Tài liệu cũ về 13 bảng/12 models đã bị loại khỏi vai trò nền tảng thiết kế.

## 5. Bộ tài liệu đã đồng bộ

| File | Trạng thái |
|---|---|
| `AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md` | Bản nguồn được cung cấp, chép nguyên văn vào docs |
| `DECISION_UPDATE_2026-11-30.md` | Quyết định mới: ưu tiên chức năng, làm lại Database và mở rộng Frontend toàn bộ giao diện |
| `README.md` | Đã cập nhật đường dẫn ưu tiên và nguyên tắc |
| `PROJECT_MASTER.md` | Đã cập nhật tác nhân, nghiệp vụ, ưu tiên chức năng và quyết định làm lại Database |
| `FRONTEND_SPEC.md` | Đã cập nhật phạm vi toàn bộ giao diện Khách, Người đọc và Admin; ưu tiên chức năng chính trước |
| `BACKEND_DATABASE.md` | Đã ghi Database cũ bị bỏ làm nền tảng, phải thiết kế lại từ đầu |
| `DECISION_LOG.md` | Đã ghi quyết định mới về Database, thứ tự chức năng và toàn bộ phạm vi giao diện Frontend |
| `CURRENT_STATUS.md` | Đã phản ánh quyết định Database mới và các nội dung còn cần chốt |
| `AGENTS.md` của repository AoiBara | Không có trong ZIP; chưa thể cập nhật |

Không có repository ứng dụng trong thư mục làm việc này; chỉ có hướng dẫn Project ChatGPT và thư mục `sources/` đồng bộ, được giữ nguyên. Vì vậy chưa cập nhật `AGENTS.md` của repository và không tuyên bố các tài liệu đã được đưa vào repository.
