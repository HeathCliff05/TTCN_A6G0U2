# AOIBARA – PROJECT MASTER

**Căn cứ nghiệp vụ:** [Văn bản bàn giao trung tâm v1.0 ngày 30/11/2026](AOIBARA_CENTRAL_HANDOVER_v1.0_2026-11-30.md). Nhóm trưởng Backend-Database có quyền quyết định nghiệp vụ, kiến trúc, Database và API.

## 1. Tổng quan và công nghệ

AoiBara là hệ thống đọc truyện trực tuyến. Kiến trúc đã chốt là Laravel Full-stack MVC, Laravel Blade và MySQL; Backend xử lý nghiệp vụ, phân quyền và truy cập dữ liệu. Các tài liệu kỹ thuật cũ ghi nhận Laravel 13.11, PHP 8.3.36, Eloquent, Bootstrap 5, JavaScript thuần và Vite; cần đối chiếu cấu hình repository nếu nhiệm vụ yêu cầu xác minh phiên bản thực tế. Không tự ý đổi framework hoặc kiến trúc.

## 2. Tác nhân và sản phẩm

- **Khách:** tra cứu/tìm kiếm/lọc truyện công khai, xem chi tiết và đăng ký.
- **Người đọc:** đọc truyện, tài khoản cá nhân, xu, thư viện, lịch sử, bình luận, tùy chỉnh giao diện và thông báo theo văn bản trung tâm.
- **Quản trị viên:** một cấp quyền duy nhất; trực tiếp quản lý truyện/chương, thể loại, tài khoản, gói xu, đơn nạp/giao dịch, bình luận và thống kê. Không có Author/Tác giả, Super Admin hoặc quy trình duyệt truyện.
- **Cổng thanh toán:** hệ thống bên ngoài xác nhận giao dịch theo luồng máy chủ.

## 3. Phạm vi Frontend

Theo xác nhận mới của nhóm trưởng, Frontend phụ trách **toàn bộ phần giao diện của hệ thống** cho Khách, Người đọc và Quản trị viên, theo nghiệp vụ và quyền hạn đã chốt. Các giao diện gồm phần công khai (tra cứu/tìm kiếm/lọc, chi tiết truyện, đăng ký), trải nghiệm Người đọc (đọc truyện, tài khoản, xu/VIP và các tiện ích) và khu vực Admin (quản lý nội dung, tài khoản, gói xu/giao dịch, bình luận và thống kê).

Phạm vi Reader-only của chỉ thị cũ được thay thế về phạm vi tổng thể. Frontend có thể hỗ trợ công việc ngoài giao diện khi thật sự cần thiết và có phối hợp. Điều này không trao quyền tự quyết nghiệp vụ, phân quyền, Database, kiến trúc Backend hoặc API; nhóm trưởng Backend-Database vẫn là người quyết định cuối cùng. Không xây dựng giao diện Author/Tác giả hoặc Super Admin vì các vai trò này không thuộc hệ thống.

Dark Theme và Desktop-first/Responsive Mobile từ chỉ thị trước tiếp tục là quyết định giao diện hiện có; áp dụng thống nhất cho các nhóm trang, có thể tinh chỉnh theo ngữ cảnh sử dụng mà không tự đổi nghiệp vụ.

## 4. Tích hợp và API

Frontend không truy cập Database, không tự quyết định quyền VIP, xu, thanh toán hay trạng thái nghiệp vụ. Trước tích hợp phải có hợp đồng giao tiếp đủ rõ: chức năng, route/API, method, request, validation, xác thực/phân quyền, response, lỗi và các quy tắc giao dịch liên quan. Laravel Blade/MVC là kiến trúc đã chốt; nhóm trưởng quyết định từng chức năng dùng web routes/Blade hay API. Không tự giả định REST API hoặc tự tạo hợp đồng.

## 5. Database – quyết định cập nhật ngày 30/11/2026

Theo quyết định mới của nhóm trưởng Backend-Database, Database cũ bị bỏ và Database sẽ được phân tích, thiết kế lại từ đầu. Danh sách 13 bảng, migrations và 12 models trong tài liệu cũ không còn là nền tảng/chuẩn để triển khai thiết kế mới. Quy trình mới: thực thể nghiệp vụ → thuộc tính/khóa/quan hệ → ERD → rà soát và duyệt → migrations → xác minh Database.

Các chi tiết kỹ thuật cũ không được tự động đưa sang schema mới. Có thể tham khảo lại từng quyết định không mâu thuẫn, nhưng phải phân tích và duyệt lại theo nghiệp vụ hiện hành. Không có thao tác nào trên repository hoặc database thật được thực hiện trong lượt cập nhật tài liệu này.

## 6. Quy tắc nghiệp vụ nền tảng

- Tài khoản bị khóa vẫn giữ dữ liệu, xu, giao dịch, thư viện và quyền VIP; không xóa cứng trong quản trị thông thường.
- Nội dung do Admin quản lý trực tiếp; truyện/chương có thể ẩn hoặc ngừng phát hành, không mở khóa mới khi đã ẩn/ngừng phát hành; quyền VIP đã mua vẫn được giữ.
- Xu nạp theo gói cố định. Đơn lưu giá và số xu lúc tạo; chỉ cộng xu sau xác minh máy chủ thành công, chống callback trùng và cập nhật nhất quán. Trình duyệt chuyển hướng thành công không đủ căn cứ cộng xu.
- Admin cộng xu thủ công phải có số lượng, lý do, người thực hiện, lịch sử giao dịch và cập nhật nhất quán trong transaction; đây không phải thanh toán cổng.
- Mở khóa VIP cần kiểm tra chương/quyền/số dư, trừ xu và cấp quyền nhất quán. Giá tại thời điểm mua và lịch sử giao dịch cần được bảo toàn theo thiết kế được nhóm trưởng duyệt.
- Bình luận nằm trên trang chi tiết truyện, không gắn với chương. Người đọc xóa bình luận của mình; Admin xem, ẩn hoặc xóa vi phạm.
- Admin có thống kê hệ thống. Chỉ số, công thức, kỳ lọc, nguồn dữ liệu và hiển thị cụ thể chưa được định nghĩa trong văn bản trung tâm; không tự suy diễn.

## 7. Thứ tự ưu tiên chức năng

Nguyên tắc triển khai đã được nhóm trưởng xác nhận: **chức năng chính trước, chức năng phụ sau**. Để biến nguyên tắc thành thứ tự công việc, ưu tiên nền tảng cốt lõi trước:

1. Tài khoản và quyền truy cập cơ bản; tra cứu truyện, chi tiết truyện và đọc chương.
2. Quản trị nội dung truyện/chương và thể loại.
3. Luồng xu và VIP: gói xu, đơn nạp/thanh toán, lịch sử giao dịch, cộng xu thủ công, mở khóa chương.
4. Sau khi luồng chính ổn định: thư viện/theo dõi, lịch sử đọc, thông báo, tùy chỉnh giao diện đọc, bình luận và thống kê Admin.

Đây là thứ tự ưu tiên chức năng, không thay đổi quyền quyết định của Backend-Database về nghiệp vụ, schema hay API. Frontend áp dụng thứ tự này cho giao diện Khách, Người đọc và Admin.

## 8. Quy tắc cho AI và cập nhật

Đọc README, bản bàn giao trung tâm và tài liệu chuyên trách trước khi làm. Phân biệt quyết định, trạng thái cũ, giả định và câu hỏi mở. Không tự thêm vai trò, bảng, field, API, nghiệp vụ hoặc quyết định thay trưởng Backend-Database. Khi phát hiện mâu thuẫn, nêu hai nguồn và ghi vào Decision Log/Current Status; chỉ thay đổi sau xác nhận có thẩm quyền. Không sửa code, Database hoặc migrations khi nhiệm vụ chỉ yêu cầu tài liệu.
