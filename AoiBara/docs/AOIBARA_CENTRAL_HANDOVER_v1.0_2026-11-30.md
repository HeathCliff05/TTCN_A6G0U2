# AOIBARA – VĂN BẢN BÀN GIAO TRUNG TÂM DỰ ÁN

**Phiên bản:** 1.0  
**Ngày cập nhật:** 30/11/2026  
**Mục đích:** Làm nguồn thông tin thống nhất cho Codex, Backend, Database, Frontend, phân tích – thiết kế hệ thống và các cuộc trò chuyện AI trong Project.

---

# I. QUY ĐỊNH CHUNG VÀ NGUYÊN TẮC LÀM VIỆC

## 1. Vai trò và quyền quyết định

Dự án có 2 thành viên:

- **Nhóm trưởng:** Phụ trách Backend và Database, đồng thời chịu trách nhiệm quyết định nghiệp vụ, kiến trúc hệ thống, thiết kế dữ liệu và quy ước API.
- **Thành viên Frontend:** Phụ trách giao diện và trải nghiệm người dùng, triển khai dựa trên yêu cầu nghiệp vụ, API và cấu trúc dữ liệu đã được nhóm trưởng thống nhất.

Quy định:

1. Backend và Database là cơ sở quyết định cách hệ thống vận hành.
2. Frontend không tự ý thay đổi nghiệp vụ, quyền hạn, cấu trúc dữ liệu hoặc quy ước API.
3. Nếu Frontend phát hiện yêu cầu Backend chưa rõ hoặc không khả thi, phải trao đổi trước khi triển khai.
4. Mọi thay đổi ảnh hưởng đến nghiệp vụ, Database hoặc API phải được nhóm trưởng chấp thuận.
5. Không để các cuộc trò chuyện AI tự đưa ra quyết định mâu thuẫn với quyết định đã chốt.
6. Khi có quyết định mới, phải cập nhật văn bản bàn giao này và những tài liệu liên quan.

## 2. Nguyên tắc làm việc với AI và Codex

AI phải tuân thủ các nguyên tắc sau:

- Không tự suy diễn yêu cầu còn thiếu thành nghiệp vụ chính thức.
- Không tự ý thêm chức năng, tác nhân, bảng dữ liệu, trường dữ liệu hoặc API khi chưa có căn cứ.
- Phân biệt rõ nội dung đã chốt, nội dung đang đề xuất và nội dung chưa quyết định.
- Khi phát hiện mâu thuẫn, phải chỉ ra vị trí mâu thuẫn và đề xuất phương án; không tự chọn phương án thay người dùng.
- Khi được yêu cầu kiểm tra tài liệu, phải kiểm tra toàn diện trong một lượt, tránh yêu cầu sửa từng lỗi nhỏ qua nhiều vòng.
- Khi được yêu cầu chỉnh sửa code, phải đọc cấu trúc dự án và các file liên quan trước khi thay đổi.
- Không ghi đè hoặc xóa code hiện có khi chưa hiểu chức năng và quan hệ phụ thuộc.
- Không tự ý cài thư viện, thay đổi framework hoặc thay đổi kiến trúc.
- Sau mỗi thay đổi phải nêu rõ file đã chỉnh, mục đích, ảnh hưởng và cách kiểm tra.
- Không tuyên bố đã hoàn thành nếu chưa thực sự kiểm tra kết quả.

## 3. Quy tắc ưu tiên nguồn thông tin

Khi các nguồn có nội dung khác nhau, áp dụng thứ tự:

1. Quyết định mới nhất được nhóm trưởng xác nhận.
2. Văn bản bàn giao trung tâm đã cập nhật.
3. Tài liệu yêu cầu và Use Case đã được chốt.
4. Tài liệu thiết kế Backend, Database và API đã được phê duyệt.
5. Code thực tế trong repository.
6. Nội dung đề xuất của AI hoặc tài liệu tham khảo.

Code thực tế không mặc nhiên được xem là đúng nếu nó trái với yêu cầu đã chốt. Phải báo cáo sai lệch trước khi sửa.

---

# II. THÔNG TIN TỔNG QUAN DỰ ÁN

## 1. Tên dự án

**AoiBara – Hệ thống đọc truyện trực tuyến.**

## 2. Mục tiêu

Xây dựng một website đọc truyện trực tuyến, cho phép khách tra cứu truyện, người đọc quản lý hoạt động đọc và sử dụng xu để mở khóa chương VIP. Quản trị viên quản lý nội dung, người dùng, giao dịch và hoạt động của hệ thống.

## 3. Công nghệ đã thống nhất

- Backend: Laravel, PHP.
- Frontend: Blade và các công nghệ giao diện tương ứng với cấu trúc Laravel.
- Database: MySQL.
- Môi trường phát triển: Laragon.
- IDE: Visual Studio Code.
- Quản lý mã nguồn: Git và GitHub.
- Công cụ hỗ trợ: Codex.

Không tự ý chuyển sang framework hoặc kiến trúc khác nếu chưa được nhóm trưởng chấp thuận.

## 4. Nguyên tắc kiến trúc

- Laravel là nền tảng Backend chính.
- Backend chịu trách nhiệm xử lý nghiệp vụ, xác thực, phân quyền và truy cập dữ liệu.
- Database phải phản ánh đúng nghiệp vụ đã phân tích.
- Frontend không được tự quyết định kết quả nghiệp vụ hoặc quyền truy cập.
- Không tin tưởng dữ liệu quan trọng do trình duyệt gửi lên.
- Các thao tác liên quan đến số dư xu, giao dịch và quyền mở khóa phải được kiểm soát ở phía máy chủ.
- Phải bảo đảm tính nhất quán dữ liệu và khả năng kiểm tra lịch sử thao tác.

---

# III. CÁC QUYẾT ĐỊNH NGHIỆP VỤ ĐÃ CHỐT

## 1. Tác nhân hệ thống

Hệ thống có 3 tác nhân người dùng chính:

1. Khách.
2. Người đọc.
3. Quản trị viên.

Ngoài ra có một hệ thống bên ngoài:

4. Cổng thanh toán.

Không có vai trò Tác giả trong phạm vi sản phẩm hiện tại.

Không có chức năng đăng ký làm tác giả, gửi yêu cầu đăng tải truyện hoặc chờ duyệt nội dung.

## 2. Khách

Khách chưa đăng nhập, có thể:

- Tra cứu truyện công khai.
- Tìm kiếm và lọc truyện công khai.
- Xem thông tin chi tiết truyện.
- Đăng ký tài khoản.

## 3. Người đọc

Người đọc đã đăng ký và đăng nhập, có thể:

- Đăng nhập và đăng xuất.
- Cập nhật thông tin cá nhân.
- Đọc chương miễn phí.
- Đọc chương VIP đã mở khóa.
- Mở khóa chương VIP bằng xu.
- Xem số dư xu và lịch sử giao dịch.
- Nạp xu qua các gói xu cố định.
- Quản lý thư viện truyện.
- Theo dõi truyện trong thư viện để nhận thông báo chương mới.
- Xem lịch sử đọc.
- Bình luận trên trang chi tiết truyện.
- Xóa bình luận do mình tạo.
- Tùy chỉnh cỡ chữ và giao diện sáng/tối.
- Xem thông báo.

Lịch sử đọc lưu chương gần nhất đã đọc của mỗi truyện.

Bình luận chỉ nằm trên trang chi tiết truyện, không gắn với từng chương.

## 4. Quản trị viên

Chỉ có một cấp Quản trị viên. Các tài khoản Quản trị viên có cùng quyền hạn, không có Super Admin.

Quản trị viên có thể:

- Đăng nhập và đăng xuất.
- Tra cứu, tìm kiếm toàn bộ truyện, kể cả truyện không công khai.
- Đọc toàn bộ truyện và chương, kể cả nội dung ẩn hoặc VIP, không cần mở khóa.
- Tạo, cập nhật và quản lý truyện.
- Tạo, cập nhật và quản lý chương.
- Thiết lập chương miễn phí hoặc VIP và giá xu.
- Quản lý thể loại.
- Xem, khóa và mở khóa tài khoản người dùng.
- Quản lý gói xu.
- Theo dõi đơn nạp và lịch sử giao dịch.
- Cộng xu thủ công cho người dùng.
- Xem, ẩn hoặc xóa bình luận vi phạm.
- Xem thống kê hệ thống.

Quản trị viên không sử dụng các chức năng cá nhân của Người đọc như thư viện, lịch sử đọc cá nhân, nạp xu hoặc mở khóa VIP.

Quản trị viên trực tiếp quản lý nội dung. Không có quy trình kiểm duyệt hoặc phê duyệt truyện trước khi đăng.

Khi tạo truyện, hệ thống cần ghi nhận tài khoản Quản trị viên thực hiện để phục vụ truy vết.

## 5. Quản lý tài khoản

- Tài khoản người dùng có thể bị khóa hoặc mở khóa.
- Không xóa cứng tài khoản trong nghiệp vụ quản trị thông thường.
- Khóa tài khoản không làm mất dữ liệu, số dư xu, lịch sử giao dịch, thư viện hoặc quyền mở khóa VIP đã có.
- Tài khoản bị khóa không được tiếp tục sử dụng các chức năng yêu cầu đăng nhập.

## 6. Quản lý truyện và chương

- Quản trị viên là người trực tiếp tạo và quản lý nội dung.
- Có thể thay đổi trạng thái hiển thị và tình trạng phát hành.
- Không xóa cứng nội dung theo cách làm mất dữ liệu lịch sử.
- Truyện hoặc chương bị ẩn/ngừng phát hành không được mở khóa mới.
- Người dùng đã mở khóa chương VIP vẫn giữ quyền đọc trước đó.

## 7. Hệ thống xu

Xu là đơn vị tiền tệ nội bộ dùng để mở khóa chương VIP.

Người đọc chỉ được nạp theo các gói xu cố định. Không cho phép tự nhập số tiền hoặc số xu tùy ý để nạp.

Quản trị viên quản lý gói xu, bao gồm:

- Tên gói.
- Số xu.
- Giá tiền.
- Trạng thái hoạt động.

Gói đã được sử dụng trong đơn nạp cũ không được xóa cứng làm mất dữ liệu lịch sử.

## 8. Nạp xu và thanh toán

Hệ thống được thiết kế để có thể tích hợp cổng thanh toán thật.

Trong giai đoạn phát triển và kiểm thử có thể dùng môi trường sandbox hoặc adapter mô phỏng, nhưng không được thiết kế theo hướng chỉ phục vụ thanh toán giả lập.

Quy trình bắt buộc:

1. Người đọc chọn gói xu.
2. Backend tạo đơn nạp ở trạng thái chờ thanh toán.
3. Đơn nạp lưu thông tin giá tiền và số xu tại thời điểm tạo.
4. Người đọc thực hiện thanh toán qua cổng thanh toán.
5. Backend tiếp nhận callback/webhook hoặc kết quả xác nhận.
6. Backend xác minh giao dịch phía máy chủ.
7. Chỉ khi giao dịch hợp lệ và thành công mới cộng xu.
8. Cập nhật đơn nạp, số dư và lịch sử giao dịch một cách nhất quán.
9. Mỗi đơn nạp chỉ được cộng xu một lần.

Không được cộng xu chỉ vì trình duyệt chuyển hướng về trang thông báo thành công.

Phải có cơ chế chống xử lý trùng giao dịch và xác minh chữ ký/trạng thái giao dịch theo phương thức của cổng thanh toán.

Các trạng thái đơn nạp dự kiến:

- pending.
- paid.
- failed.
- cancelled.
- expired.

Nếu có đề xuất thay đổi trạng thái hoặc cách xử lý, phải trình nhóm trưởng duyệt.

## 9. Cộng xu thủ công

Quản trị viên được phép cộng xu thủ công cho tài khoản người dùng.

Khi thực hiện phải:

- Chọn tài khoản.
- Nhập số xu cần cộng.
- Nhập lý do.
- Ghi nhận tài khoản Quản trị viên thực hiện.
- Cập nhật số dư và ghi lịch sử giao dịch.
- Thực hiện cập nhật số dư và ghi giao dịch trong cùng một database transaction.

Không xem thao tác cộng xu thủ công là giao dịch thanh toán qua cổng.

## 10. Mở khóa chương VIP

- Người đọc sử dụng xu trong tài khoản.
- Backend kiểm tra trạng thái chương, quyền sở hữu và số dư.
- Trừ xu, ghi nhận giao dịch và tạo quyền mở khóa trong cùng database transaction.
- Mỗi tài khoản chỉ cần mở khóa một lần cho mỗi chương.
- Quyền đọc chương VIP đã mở khóa được duy trì vĩnh viễn.
- Lưu giá xu tại thời điểm mở khóa.
- Thay đổi giá chương chỉ ảnh hưởng đến lượt mở khóa mới.
- Sửa nội dung chương không làm mất quyền đã mua.
- Chương bị ẩn hoặc truyện bị ẩn/ngừng phát hành thì không cho mở khóa mới.
- Quyền mở khóa đã có vẫn được giữ lại.

## 11. Quản lý bình luận

- Người đọc bình luận trên trang chi tiết truyện.
- Người đọc chỉ được xóa bình luận của mình.
- Quản trị viên được xem, ẩn hoặc xóa bình luận vi phạm.
- Không có bình luận gắn với từng chương trong phạm vi hiện tại.

## 12. Thống kê hệ thống

Các số liệu phải được phân biệt rõ:

- Số lượng tài khoản.
- Số lượng truyện.
- Số lượng chương.
- Lượt đọc.
- Số đơn nạp thành công.
- Tổng tiền nạp thành công.
- Tổng xu đã cấp, bao gồm xu từ nạp tiền và xu cộng thủ công.
- Tổng xu đã tiêu thụ để mở khóa VIP.
- Tổng số dư xu hiện tại.

Không được đánh đồng tiền nạp với xu đã tiêu thụ hoặc doanh thu thực tế.

---

# IV. DANH SÁCH USE CASE ĐÃ CHỐT

Tổng cộng 20 Use Case.

## Khách

- UC-01: Tra cứu truyện.
- UC-02: Tìm kiếm và lọc truyện.
- UC-03: Đăng ký tài khoản.

## Người đọc

- UC-04: Quản lý tài khoản.
- UC-05: Đọc truyện.
- UC-06: Mở khóa chương VIP.
- UC-07: Quản lý xu và nạp xu.
- UC-08: Quản lý thư viện truyện.
- UC-09: Xem lịch sử đọc.
- UC-10: Quản lý bình luận.
- UC-11: Tùy chỉnh giao diện đọc.
- UC-12: Xem thông báo.

## Quản trị viên

- UC-13: Quản lý truyện.
- UC-14: Quản lý chương.
- UC-15: Quản lý thể loại.
- UC-16: Quản lý tài khoản người dùng.
- UC-17: Quản lý gói xu.
- UC-18: Quản lý đơn nạp và giao dịch.
- UC-19: Quản lý bình luận.
- UC-20: Xem thống kê hệ thống.

## Quan hệ tác nhân – Use Case

**Khách:**
- UC-01, UC-02, UC-03.

**Người đọc:**
- UC-01 đến UC-12.

**Quản trị viên:**
- UC-01, UC-02, UC-04, UC-05 và UC-13 đến UC-20.

**Cổng thanh toán:**
- UC-07.

Người đọc và Quản trị viên là hai vai trò độc lập, không có quan hệ kế thừa.

---

# V. ĐỊNH HƯỚNG PHÂN TÍCH VÀ THIẾT KẾ DATABASE

Đây là giai đoạn tiếp theo của dự án.

## 1. Mục tiêu

Phân tích và thiết kế Database phải dựa trên:

- Yêu cầu nghiệp vụ đã chốt.
- Tài liệu Use Case.
- Quyền hạn của từng tác nhân.
- Các luồng xử lý thực tế.
- Yêu cầu nhất quán dữ liệu và lịch sử giao dịch.

Không được tạo bảng chỉ vì thấy một tính năng trên giao diện. Mỗi bảng và quan hệ phải có lý do nghiệp vụ cụ thể.

## 2. Quy trình thực hiện

Thực hiện theo thứ tự:

1. Xác định các thực thể nghiệp vụ.
2. Xác định thuộc tính của từng thực thể.
3. Xác định khóa chính, khóa ngoại và ràng buộc duy nhất.
4. Xác định quan hệ 1-1, 1-n, n-n.
5. Xây dựng ERD.
6. Kiểm tra chuẩn hóa và tính toàn vẹn dữ liệu.
7. Xác định các ràng buộc nghiệp vụ cần bảo vệ ở Database.
8. Chuyển thiết kế đã duyệt thành Laravel Migrations.
9. Kiểm tra Migration và cấu trúc Database thực tế.
10. Đối chiếu Database với Backend, API và Use Case.

## 3. Những nghiệp vụ Database cần đặc biệt chú ý

- Quan hệ giữa tài khoản, vai trò và quyền hạn.
- Truyện, chương và thể loại.
- Trạng thái hiển thị và phát hành của truyện/chương.
- Thư viện và theo dõi truyện.
- Lịch sử đọc.
- Bình luận và kiểm duyệt bình luận.
- Số dư xu.
- Gói xu.
- Đơn nạp.
- Giao dịch thanh toán.
- Lịch sử cộng xu thủ công.
- Giao dịch tiêu xu.
- Quyền mở khóa chương VIP.
- Thông báo.
- Thống kê.

Đặc biệt, phải phân tích kỹ việc lưu lịch sử giao dịch, chống cộng xu trùng, giá gói xu tại thời điểm đặt đơn và giá chương tại thời điểm mở khóa.

## 4. Nguyên tắc thiết kế

- Không để số dư xu thay đổi mà không có bản ghi giao dịch tương ứng.
- Không để một đơn nạp được cộng xu nhiều lần.
- Không để một lần mở khóa bị trừ xu nhiều lần.
- Các thao tác cập nhật nhiều bảng có liên quan phải sử dụng transaction.
- Có ràng buộc phù hợp để chống dữ liệu trùng và dữ liệu mồ côi.
- Không xóa dữ liệu lịch sử cần thiết cho kiểm tra và thống kê.
- Chỉ lưu dữ liệu thực sự cần thiết; tránh thiết kế quá phức tạp.
- Phân biệt dữ liệu hiện tại và dữ liệu snapshot lịch sử.
- Phải kiểm tra khả năng mở rộng và bảo trì, nhưng không thiết kế dư thừa so với phạm vi đồ án.

## 5. Laravel Migrations và MySQL Workbench

- Laravel Migrations là nguồn chính thức để tạo và quản lý cấu trúc Database.
- MySQL Workbench dùng để xem, kiểm tra, trực quan hóa ERD và hỗ trợ truy vấn.
- Không tạo hai nguồn cấu trúc Database độc lập.
- Mọi thay đổi cấu trúc Database phải được thể hiện bằng Migration.
- Phải kiểm tra khả năng chạy Migration từ đầu trên môi trường sạch.

---

# VI. QUY ƯỚC BACKEND VÀ API

Backend là nơi thực thi nghiệp vụ và kiểm soát quyền truy cập.

Khi thiết kế API cần xác định rõ:

- Endpoint.
- HTTP method.
- Request parameters/body.
- Validation.
- Authentication.
- Authorization.
- Response format.
- Error handling.
- Quy tắc phân trang và lọc.
- Transaction và xử lý lỗi.
- Quy tắc chống gửi yêu cầu trùng đối với giao dịch quan trọng.

Không tự ý thiết kế API chỉ dựa trên cách Frontend muốn hiển thị giao diện.

Trước khi triển khai Frontend, phải có hợp đồng API đủ rõ để hai bên làm việc độc lập.

---

# VII. QUY ĐỊNH CHO FRONTEND

Frontend triển khai theo thiết kế đã chốt:

- Phong cách Dark Theme.
- Phạm vi giao diện chỉ dành cho Người đọc.
- Ưu tiên Desktop trước, sau đó Responsive Mobile.
- Không xây dựng giao diện quản trị trong phạm vi Frontend đã giao cho thành viên phụ trách.
- Không tự thêm chức năng hoặc thay đổi nghiệp vụ.
- Không tự xử lý thanh toán hoặc cộng xu ở phía trình duyệt.
- Không tự quyết định quyền truy cập nội dung VIP.
- Mọi dữ liệu và hành động nghiệp vụ phải thông qua Backend.

Giao diện phải phản ánh đúng trạng thái thực tế từ Backend, không dùng dữ liệu giả làm kết quả nghiệp vụ chính thức.

---

# VIII. QUY ĐỊNH LÀM VIỆC VỚI CODEX

Codex được sử dụng để đọc, phân tích, chỉnh sửa và kiểm tra repository AoiBara.

## 1. Trước khi chỉnh sửa

Codex phải:

1. Đọc các file hướng dẫn dự án và quy tắc Agent hiện có.
2. Đọc cấu trúc repository.
3. Xác định công nghệ, kiến trúc và các module liên quan.
4. Kiểm tra Migration, Model, Controller, Service, Route và các file liên quan nếu có.
5. Đối chiếu code hiện tại với văn bản bàn giao.
6. Báo cáo những gì đã tồn tại, những gì còn thiếu và những gì đang sai lệch.
7. Đề xuất kế hoạch trước khi thay đổi các phần có ảnh hưởng lớn.

Không tạo file hoặc cấu trúc mới nếu repository đã có thành phần tương ứng mà chưa kiểm tra.

## 2. Khi chỉnh sửa

- Chỉnh sửa đúng phạm vi được giao.
- Giữ nguyên những chức năng không liên quan.
- Không tự ý xóa code.
- Không tự ý thay đổi tên bảng, cột, route hoặc API đã được sử dụng.
- Nếu cần thay đổi cấu trúc dữ liệu, phải giải thích ảnh hưởng đến dữ liệu cũ và các module liên quan.
- Ưu tiên thay đổi nhỏ, có kiểm soát và dễ kiểm tra.
- Không giả định Migration đã chạy thành công khi chưa thực sự kiểm tra.

## 3. Sau khi chỉnh sửa

Codex phải báo cáo:

- File đã tạo.
- File đã sửa.
- File đã xóa (nếu có, phải được cho phép).
- Mục đích thay đổi.
- Ảnh hưởng đến Database, Backend, API và Frontend.
- Các lệnh kiểm tra đã thực hiện.
- Kết quả kiểm tra.
- Những vấn đề còn tồn tại.

Không được báo hoàn thành nếu chưa kiểm tra.

## 4. Quy tắc khi làm việc theo từng cuộc trò chuyện

Mỗi cuộc trò chuyện có thể phụ trách một phần riêng, nhưng phải tuân thủ văn bản trung tâm.

Ví dụ:

- Cuộc trò chuyện Database: phân tích thực thể, ERD, Migration và ràng buộc dữ liệu.
- Cuộc trò chuyện Backend: xử lý nghiệp vụ, xác thực, phân quyền và API.
- Cuộc trò chuyện Frontend: giao diện và tích hợp API.
- Cuộc trò chuyện Phân tích và thiết kế: báo cáo, sơ đồ và tài liệu học thuật.
- Codex: đọc và thao tác trực tiếp trên repository theo yêu cầu.

Không tự ý đưa ra quyết định nằm ngoài phạm vi phụ trách.

---

# IX. TÌNH TRẠNG HIỆN TẠI VÀ CÔNG VIỆC TIẾP THEO

## Đã hoàn thành hoặc đã chốt

- Định hướng và phạm vi sản phẩm AoiBara.
- Vai trò và quyền hạn các tác nhân.
- Các quyết định nghiệp vụ chính.
- Danh sách 20 Use Case.
- Quan hệ tác nhân – Use Case.
- Nội dung báo cáo Phân tích Use Case đã qua rà soát.
- Sơ đồ Use Case tổng quát đang được triển khai bằng draw.io.

## Giai đoạn tiếp theo

**Phân tích và thiết kế cơ sở dữ liệu.**

Các đầu việc:

1. Kiểm tra repository hiện tại.
2. Kiểm tra các Migration và Model đang có.
3. Đối chiếu cấu trúc hiện tại với yêu cầu nghiệp vụ.
4. Xác định các thực thể và quan hệ.
5. Thiết kế ERD.
6. Rà soát và chốt thiết kế Database.
7. Triển khai Migration.
8. Kiểm tra Database thực tế.
9. Sau đó tiếp tục hoàn thiện Backend và hợp đồng API.

Không được mặc định rằng Database hiện tại chưa có gì. Phải kiểm tra repository trước khi quyết định tạo mới hoặc chỉnh sửa.

---

# X. YÊU CẦU ĐỐI VỚI MỌI CUỘC TRÒ CHUYỆN AI TRONG PROJECT

Khi tiếp nhận văn bản này, AI phải:

1. Xem đây là tài liệu bối cảnh chung của AoiBara.
2. Nắm rõ vai trò nhóm trưởng phụ trách Backend và Database.
3. Tuân thủ các quyết định nghiệp vụ đã chốt.
4. Không tự ý thay đổi chức năng hoặc quyền hạn.
5. Phân biệt nội dung đã chốt với nội dung đang phân tích.
6. Khi có yêu cầu mới từ nhóm trưởng, cập nhật theo yêu cầu mới và chỉ ra những tài liệu bị ảnh hưởng.
7. Không bắt người dùng nhắc lại các quyết định đã có trong văn bản.
8. Trả lời trực tiếp, rõ ràng, có kết luận; đúng thì xác nhận đúng, sai thì chỉ rõ sai.
9. Ưu tiên tính thực tế, khả năng triển khai và sự nhất quán toàn hệ thống.
10. Nếu phát hiện mâu thuẫn giữa các phần, phải báo cáo trước khi thực hiện thay đổi.

**Nguyên tắc cuối cùng:**

AoiBara phải được phát triển như một hệ thống thống nhất. Database, Backend, API, Frontend và tài liệu phân tích – thiết kế phải cùng phản ánh một bộ nghiệp vụ. Không để mỗi thành viên hoặc mỗi công cụ AI tự xây dựng một phiên bản hệ thống khác nhau.
