# AOIBARA – TÀI LIỆU DỰ ÁN

**Nguồn ưu tiên:** [`AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md`](AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md) cùng các quyết định mới hơn tại [`DECISION_UPDATE_2026-11-30.md`](DECISION_UPDATE_2026-11-30.md). Bản v1.0 được giữ nguyên làm nguồn gốc; quyết định bổ sung mới hơn áp dụng cho thứ tự chức năng, việc thiết kế lại Database và phạm vi Frontend toàn hệ thống.

## Đọc tài liệu theo thứ tự

1. Đọc văn bản bàn giao trung tâm để nắm nghiệp vụ và quyền quyết định.
2. Đọc [`PROJECT_MASTER.md`](PROJECT_MASTER.md) để biết phạm vi và quy tắc điều phối.
3. Chọn tài liệu chuyên trách: [`FRONTEND_SPEC.md`](FRONTEND_SPEC.md) hoặc [`BACKEND_DATABASE.md`](BACKEND_DATABASE.md).
4. Xem [`DECISION_LOG.md`](DECISION_LOG.md) để phân biệt quyết định đã chốt và việc còn chờ xác nhận; xem [`CURRENT_STATUS.md`](CURRENT_STATUS.md) để nắm trạng thái có căn cứ.

## Quyền quyết định và xử lý mâu thuẫn

Nhóm trưởng Backend-Database quyết định nghiệp vụ, kiến trúc hệ thống, dữ liệu và quy ước API. Frontend triển khai theo các nội dung đã thống nhất, không tự đổi nghiệp vụ, quyền hạn, cấu trúc dữ liệu hoặc API. Khi thấy mâu thuẫn, ghi rõ hai nguồn và chờ nhóm trưởng xác nhận; không tự chọn một phương án.

Thứ tự áp dụng: quyết định mới nhất được nhóm trưởng xác nhận → văn bản bàn giao trung tâm hiện hành → yêu cầu/Use Case đã chốt → thiết kế Backend/Database/API đã duyệt → code thực tế (dùng làm bằng chứng triển khai, không tự động hợp thức hóa sai lệch) → đề xuất AI.

## Các điểm nghiệp vụ phải giữ nhất quán

- Tác nhân người dùng: Khách, Người đọc, Quản trị viên; có Cổng thanh toán bên ngoài. Không có Author/Tác giả hoặc Super Admin.
- Không có vai trò, tài khoản, chức năng đăng ký, gửi truyện hoặc quy trình duyệt dành cho Author/Tác giả. Các nhắc tới ở quyết định/spec cũ chỉ là lịch sử đã bị thay thế; không triển khai lại.
- Frontend phụ trách toàn bộ giao diện cho Khách, Người đọc và Admin; có thể hỗ trợ ngoài giao diện khi thật sự cần thiết và có phối hợp. Không có giao diện Author hoặc Super Admin.
- Quyết định cập nhật ngày 30/11/2026: Database cũ bị bỏ làm nền tảng; thiết kế Database sẽ làm lại từ đầu. Không dùng 13 bảng/migrations/12 models cũ làm chuẩn thiết kế mới.
- Ưu tiên triển khai chức năng chính trước, sau đó mới làm chức năng phụ. Danh sách nhóm ưu tiên hiện hành có trong `PROJECT_MASTER.md`.
- Phải thống nhất hợp đồng giao tiếp Backend-Frontend trước tích hợp. Laravel Blade/MVC đã chốt; việc dùng web routes/Blade hay API cho từng chức năng cần nhóm trưởng quyết định.
- Nghiệp vụ xu, thanh toán, VIP, bình luận và thống kê phải theo văn bản trung tâm. Quy tắc bảo vệ giao dịch phía máy chủ không được chuyển cho trình duyệt.

## Danh mục tài liệu

| Tài liệu | Vai trò |
|---|---|
| `AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md` | Bản nguồn bàn giao trung tâm |
| `DECISION_UPDATE_2026-11-30.md` | Quyết định bổ sung: ưu tiên chức năng, làm lại Database và phạm vi Frontend |
| `PROJECT_MASTER.md` | Tổng quan và điều phối |
| `FRONTEND_SPEC.md` | Phạm vi, thiết kế và ranh giới Frontend |
| `BACKEND_DATABASE.md` | Kiến trúc Backend, dữ liệu, nghiệp vụ và điểm cần xác minh |
| `DECISION_LOG.md` | Quyết định đã chốt và nội dung đang chờ |
| `CURRENT_STATUS.md` | Trạng thái triển khai có căn cứ |

Chưa có hợp đồng API được phê duyệt trong gói tài liệu này. Không tự tạo endpoint/schema chính thức. Không được xem lịch sử trò chuyện AI là đồng bộ tự động; các phiên làm việc phải cùng đọc bản tài liệu trong repository.
