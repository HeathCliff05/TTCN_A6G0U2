# AOIBARA – QUYẾT ĐỊNH BỔ SUNG

**Ngày:** 30/11/2026  
**Nguồn:** Xác nhận mới của nhóm trưởng Backend-Database trong cuộc trao đổi cập nhật tài liệu.  
**Quan hệ với văn bản trung tâm:** Bổ sung cho văn bản bàn giao v1.0; không sửa nội dung gốc. Nếu khác nhau, quyết định bổ sung này áp dụng cho các nội dung được cập nhật dưới đây.

## 1. Ưu tiên chức năng

Triển khai chức năng chính trước, sau đó mới tới chức năng phụ.

**Nhóm chức năng chính:**

1. Tài khoản và quyền truy cập cơ bản.
2. Tra cứu truyện, xem chi tiết và đọc chương.
3. Admin quản lý truyện, chương và thể loại.
4. Xu, gói nạp, thanh toán, lịch sử giao dịch, cộng xu thủ công và mở khóa VIP.

**Nhóm chức năng phụ, triển khai sau khi luồng chính ổn định:** thư viện/theo dõi, lịch sử đọc, thông báo, tùy chỉnh giao diện đọc, bình luận và thống kê Admin.

Đây là thứ tự ưu tiên triển khai, không thay đổi phạm vi sản phẩm đã chốt hoặc quyền quyết định nghiệp vụ của nhóm trưởng.

## 2. Thiết kế lại Database

Database cũ bị bỏ; Database sẽ được làm lại từ đầu. Thiết kế cũ (bao gồm các con số 13 bảng/12 models và migrations được mô tả trong tài liệu cũ) không còn là nền tảng của thiết kế mới.

Thứ tự công việc: phân tích thực thể nghiệp vụ → thuộc tính, khóa và quan hệ → ERD → rà soát/duyệt → triển khai migrations → xác minh database. Các nghiệp vụ trong bản bàn giao trung tâm là căn cứ thiết kế. Không đưa các bảng/field cũ vào thiết kế mới theo quán tính; mỗi thành phần phải được phân tích lại theo nghiệp vụ đã chốt.

Quyết định này cập nhật tài liệu. Nó không đồng nghĩa đã xóa database vật lý, repository, migrations hay models trong máy/repository; không có thao tác nào như vậy được thực hiện ở lượt này.

## 3. Giải thích câu hỏi về phạm vi trang Khách

Nhóm trưởng làm rõ: Frontend phụ trách **toàn bộ phần giao diện của hệ thống**, gồm giao diện Khách, Người đọc và Quản trị viên theo tác nhân/nghiệp vụ đã chốt. Frontend có thể hỗ trợ công việc ngoài phạm vi giao diện khi thật sự cần thiết và có phối hợp.

Điều này thay thế giới hạn Reader-only trong chỉ thị Frontend cũ về phạm vi tổng thể. Danh sách trang Reader cũ chỉ còn mô tả một nhóm giao diện, không phải toàn bộ trách nhiệm Frontend. Không có giao diện Author/Tác giả hoặc Super Admin vì các vai trò đó không thuộc hệ thống.

Ranh giới trách nhiệm vẫn giữ nguyên: Frontend triển khai trình bày và trải nghiệm; không tự quyết định nghiệp vụ, quyền hạn, Database hay API. Công việc hỗ trợ ngoài giao diện không trao quyền tự thay đổi các quyết định thuộc nhóm trưởng Backend-Database. Ưu tiên chức năng chính trước chức năng phụ như mục 1.
