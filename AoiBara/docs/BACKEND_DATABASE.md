# AOIBARA – BACKEND & DATABASE

**Nguồn ưu tiên:** Văn bản bàn giao trung tâm v1.0 và các quyết định mới hơn trong [`DECISION_UPDATE_2026-11-30.md`](DECISION_UPDATE_2026-11-30.md), [`DECISION_LOG.md`](DECISION_LOG.md). Nhóm trưởng Backend-Database quyết định nghiệp vụ, kiến trúc, dữ liệu và API.

## 1. Kiến trúc đã chốt

- Laravel Full-stack MVC; Frontend và Backend trong một repository Laravel.
- Laravel Blade cho giao diện, MySQL cho cơ sở dữ liệu, Eloquent ORM cho truy cập dữ liệu.
- Tài liệu cũ ghi Laravel 13.11, PHP 8.3.36 x64, Bootstrap 5, JavaScript thuần và Vite. Giữ các lựa chọn này nếu repository hiện hành phù hợp; xác minh phiên bản từ cấu hình dự án khi cần.
- Không tự tách Frontend thành ứng dụng độc lập hoặc chuyển framework/kiến trúc khi chưa được nhóm trưởng duyệt.

Mô hình xử lý tổng quát:

```text
Browser → Route → Controller → Model → MySQL
                         ↓
                    Blade View
                         ↓
                      Browser
```

Backend xác thực, phân quyền, kiểm tra dữ liệu và thực thi nghiệp vụ phía máy chủ. Frontend không truy cập MySQL trực tiếp và không quyết định quyền truy cập nội dung VIP.

## 2. Vai trò và phạm vi nghiệp vụ

Tác nhân người dùng:

1. **Khách:** tra cứu/tìm kiếm/lọc truyện công khai, xem chi tiết và đăng ký.
2. **Người đọc:** tài khoản, đọc truyện, xu/VIP, thư viện, lịch sử đọc, bình luận, tùy chỉnh giao diện đọc và thông báo.
3. **Quản trị viên:** một cấp Admin duy nhất; quản lý truyện/chương/thể loại, tài khoản, gói xu, nạp/giao dịch, bình luận và thống kê.

Cổng thanh toán là hệ thống bên ngoài. **Không có vai trò Author/Tác giả, không có Super Admin, không có đăng ký tác giả, gửi truyện hoặc quy trình duyệt truyện/chương.** Admin trực tiếp quản lý nội dung và hệ thống cần truy vết Admin tạo nội dung.

Không dùng các cấu trúc cũ như `author_id`, `author_requests`, `AuthorRequest` hoặc `story_management_requests` làm cơ sở thiết kế mới. Thiết kế lại từ nghiệp vụ hiện hành; không tự thêm lại các cấu trúc đó.

## 3. Trạng thái và quy trình thiết kế Database

**Quyết định mới nhất:** Database cũ bị bỏ làm nền tảng; thiết kế lại từ đầu. Các khẳng định cũ về 13 bảng, migrations đã chạy, 12 models và quan hệ Eloquent không phải schema hiện hành và không được dùng làm yêu cầu thiết kế. Tài liệu này không khẳng định trạng thái vật lý của repository hoặc Database.

Thực hiện theo trình tự:

1. Phân tích yêu cầu và Use Case đã chốt.
2. Xác định thực thể nghiệp vụ và lý do tồn tại của từng thực thể.
3. Xác định thuộc tính, khóa, ràng buộc và quan hệ.
4. Thiết kế ERD.
5. Rà soát chuẩn hóa, toàn vẹn và các luồng nghiệp vụ.
6. Trình nhóm trưởng Backend-Database duyệt.
7. Sau khi duyệt mới tạo Laravel Migrations và cấu trúc Database.
8. Kiểm tra Database, rồi triển khai Models/quan hệ và đối chiếu Backend/API/Use Case.

Không chạy migration hoặc lệnh xóa dữ liệu trong phạm vi chỉ cập nhật tài liệu. Lệnh có tính phá hủy cần được cho phép rõ ràng trước khi chạy.

## 4. Yêu cầu dữ liệu cần phản ánh

Phân tích schema mới phải đáp ứng nghiệp vụ đã chốt, không mặc định tên bảng/cột:

- Tài khoản, trạng thái khóa/mở khóa và quyền Khách/Người đọc/Admin.
- Truyện, chương, thể loại; trạng thái hiển thị/phát hành; truy vết Admin tạo nội dung.
- Thư viện/theo dõi, chương đọc gần nhất của mỗi truyện và thông báo.
- Bình luận trên trang chi tiết truyện (không gắn với chương), quyền người đọc xóa bình luận của mình và quyền Admin ẩn/xóa bình luận vi phạm.
- Gói xu cố định; đơn nạp, giao dịch thanh toán, số dư và lịch sử giao dịch.
- Cộng xu thủ công có lý do và người Admin thực hiện.
- Quyền mở khóa chương VIP và lịch sử giá tại thời điểm mở khóa.
- Thống kê Admin; chỉ số và công thức cần được nhóm trưởng làm rõ trước khi chốt dữ liệu/truy vấn.

Nguyên tắc toàn vẹn:

- Không thay đổi số dư xu nếu không ghi nhận giao dịch tương ứng.
- Không cộng xu nhiều lần cho một đơn nạp; xác minh trạng thái/chữ ký theo cổng thanh toán phía máy chủ.
- Không cấp quyền mở khóa VIP hoặc trừ xu lặp lại; cập nhật số dư, lịch sử giao dịch và quyền trong transaction phù hợp.
- Lưu snapshot giá/số xu ở thời điểm tạo đơn nạp; bảo toàn lịch sử cần thiết.
- Khóa tài khoản không làm mất số dư, lịch sử giao dịch, thư viện hoặc quyền VIP; không xóa cứng tài khoản theo nghiệp vụ quản trị thông thường.
- Ẩn/ngừng phát hành truyện hoặc chương ngăn mở khóa mới; quyền đã mua tiếp tục được giữ.
- Dùng ràng buộc và transaction phù hợp sau khi thiết kế được nhóm trưởng duyệt.

Các giá trị role, trạng thái, enum, tên bảng/trường, quan hệ và ràng buộc cụ thể chưa được chốt trong tài liệu này. Không tự đặt chúng thành chuẩn chính thức.

## 5. Xu, thanh toán và VIP

Thanh toán phải có thể tích hợp cổng thật. Môi trường sandbox hoặc adapter mô phỏng chỉ dùng trong phát triển/kiểm thử; không thiết kế theo hướng chỉ hỗ trợ thanh toán giả lập.

Luồng nạp cốt lõi:

1. Người đọc chọn một gói xu cố định.
2. Backend tạo đơn chờ thanh toán và lưu snapshot giá tiền/số xu.
3. Người đọc thanh toán qua cổng.
4. Backend nhận callback/webhook hoặc kết quả xác nhận, xác minh giao dịch ở máy chủ.
5. Chỉ giao dịch hợp lệ, thành công mới được cộng xu.
6. Cập nhật đơn, số dư và lịch sử giao dịch nhất quán, chống xử lý trùng.

Không cộng xu chỉ dựa vào việc trình duyệt quay về trang “thành công”. Các trạng thái đơn nạp trong bản bàn giao là dự kiến; mọi điều chỉnh cần nhóm trưởng duyệt.

Admin cộng xu thủ công phải ghi số xu, lý do và Admin thực hiện; cập nhật số dư cùng lịch sử giao dịch trong transaction. Đây không phải giao dịch qua cổng thanh toán.

Mở khóa VIP phải kiểm tra trạng thái chương, quyền hiện có và số dư; trừ xu, ghi giao dịch và cấp quyền đọc nhất quán. Chương ẩn/ngừng phát hành không mở khóa mới; quyền đã mở khóa được giữ.

## 6. Hợp đồng Backend–Frontend

Hợp đồng giao tiếp phải được thống nhất trước khi Frontend tích hợp. Với từng luồng, xác định rõ:

- Dùng Laravel web Route/Blade hay API.
- Endpoint/route và HTTP method nếu áp dụng.
- Request, tham số và validation.
- Authentication/authorization.
- Response, lỗi, trạng thái và phân trang/lọc nếu cần.
- Chống request lặp và tính nhất quán cho giao dịch xu/thanh toán.

Laravel MVC/Blade đã chốt; không mặc định toàn hệ thống dùng REST API. Không tự tạo endpoint, JSON schema hoặc response format chính thức theo yêu cầu riêng của giao diện.

## 7. Thứ tự ưu tiên triển khai

Ưu tiên chức năng chính trước:

1. Tài khoản và quyền truy cập cơ bản.
2. Tra cứu, chi tiết và đọc truyện.
3. Admin quản lý truyện/chương/thể loại.
4. Gói xu, thanh toán, giao dịch, cộng xu thủ công và mở khóa VIP.

Sau khi các luồng chính ổn định, triển khai các chức năng phụ: thư viện/theo dõi, lịch sử đọc, thông báo, tùy chỉnh giao diện đọc, bình luận và thống kê Admin. Đây là ưu tiên triển khai; không tự ý thay đổi quyết định nghiệp vụ hoặc quyền hạn.

## 8. Các quyết định còn cần nhóm trưởng chốt

- Hợp đồng giao tiếp cụ thể và lựa chọn Route web/Blade hay API theo từng chức năng.
- Chỉ số, công thức và bộ lọc thống kê Admin.
- Giá trị cụ thể của role, trạng thái và trạng thái đơn nạp.
Cho đến khi được chốt, ghi rõ là chưa quyết định; không tự đưa vào schema hoặc API chính thức.
