# FRONTEND SPECIFICATION – AOIBARA

**Trạng thái:** APPROVED  
**Phiên bản:** Cập nhật theo xác nhận phạm vi Frontend toàn hệ thống  
**Phạm vi:** Toàn bộ giao diện Khách, Người đọc và Quản trị viên  
**Nền tảng:** Laravel Full-stack MVC

## 1. Mục tiêu triển khai

Xây dựng toàn bộ giao diện AoiBara chạy trong dự án Laravel hiện tại: các trang công khai cho Khách, trải nghiệm Người đọc và giao diện quản trị cho Admin.

Sản phẩm bàn giao là website có giao diện hoàn chỉnh, có thể điều hướng giữa các trang và hiển thị dữ liệu giả lập. Trong đợt 1, Frontend chưa kết nối Backend hoặc Database, không xử lý nghiệp vụ thực tế.

## 2. Công nghệ bắt buộc

| Thành phần | Công nghệ |
|---|---|
| Kiến trúc | Laravel Full-stack MVC |
| Backend nền tảng | Laravel 13.11 |
| Template | Laravel Blade |
| HTML | HTML5 |
| CSS | CSS3 |
| CSS Framework | Bootstrap 5 |
| JavaScript | Vanilla JavaScript |
| Icon | Bootstrap Icons |
| Build | Vite tích hợp Laravel |
| Font | Google Fonts hoặc font tương đương hỗ trợ tiếng Việt |

**Không sử dụng:** React, Vue, Angular, Tailwind CSS. Không tạo dự án Frontend độc lập.

## 3. Phạm vi giao diện

Frontend phụ trách toàn bộ phần giao diện theo nghiệp vụ đã chốt, gồm:

1. **Khách/public:** Trang chủ, danh sách/tra cứu/tìm kiếm/lọc truyện, chi tiết truyện, đăng ký và đăng nhập.
2. **Người đọc:** Đọc chương miễn phí/VIP, tài khoản cá nhân, xu và nạp xu, lịch sử giao dịch, thư viện/theo dõi, lịch sử đọc, bình luận, tùy chỉnh giao diện đọc và thông báo.
3. **Quản trị viên:** Bảng điều khiển, quản lý truyện/chương/thể loại, tài khoản, gói xu, đơn nạp/giao dịch, cộng xu thủ công, xử lý bình luận và thống kê theo nghiệp vụ đã chốt.

Không triển khai giao diện Author/Tác giả hoặc Super Admin vì các vai trò này không tồn tại trong phạm vi sản phẩm.

### Ranh giới Frontend và hỗ trợ ngoài giao diện

Phạm vi Frontend bao gồm toàn bộ giao diện, không chỉ giao diện Người đọc. Frontend có thể hỗ trợ công việc ngoài giao diện khi thật sự cần thiết và có phối hợp. Việc hỗ trợ không cho phép tự quyết định hoặc thay đổi nghiệp vụ, phân quyền, Database, kiến trúc Backend hay API; nhóm trưởng Backend-Database quyết định các nội dung đó.

**Thứ tự ưu tiên giao diện:** làm luồng chính trước (tài khoản/quyền truy cập, tra cứu và đọc truyện, quản trị nội dung, xu/thanh toán/VIP), sau đó mới làm chức năng phụ (thư viện, lịch sử, thông báo, tùy chỉnh giao diện, bình luận và thống kê). UI có thể dùng dữ liệu giả lập trong giai đoạn dựng giao diện; nghiệp vụ thật chỉ tích hợp sau khi có hợp đồng giao tiếp được thống nhất.

## 4. Quy chuẩn Dark Theme

| Thành phần | Mã màu |
|---|---|
| Background | `#0D0B12` |
| Surface | `#171421` |
| Card | `#211D2D` |
| Primary | `#9B6DDB` |
| Secondary | `#C18DE8` |
| Text | `#F4F0F8` |
| Muted | `#A49BAD` |
| Border | `#342D40` |

Quy định thiết kế:

- Phân biệt rõ Background, Surface và Card.
- Chữ có độ tương phản tốt, dễ đọc.
- Tím là màu nhấn chủ đạo, không lạm dụng.
- Ảnh bìa truyện phải nổi bật.
- Không lạm dụng hiệu ứng phát sáng, gradient hoặc animation.
- Giao diện đọc chương ưu tiên sự thoải mái khi đọc lâu.
- Có thể tinh chỉnh sắc độ nhưng phải duy trì tính thống nhất.

## 5. Bố cục và Responsive

- Desktop là kích thước thiết kế chính.
- Mobile phải responsive.
- Nội dung có chiều rộng hợp lý, không kéo giãn toàn màn hình quá mức.
- Header thống nhất giữa các trang người đọc.
- Story Card có thiết kế đồng nhất.
- Chuẩn hóa khoảng cách, bo góc, font-size và màu sắc.
- Không để tràn ngang, vỡ ảnh hoặc mất bố cục.
- Vùng văn bản đọc chương phải có chiều rộng phù hợp.

## 6. Cấu trúc thư mục đề xuất

```text
resources/
├── views/
│   ├── layouts/
│   │   ├── public.blade.php
│   │   ├── reader.blade.php
│   │   └── admin.blade.php
│   ├── components/
│   │   └── reader/
│   │       ├── header.blade.php
│   │       ├── footer.blade.php
│   │       ├── story-card.blade.php
│   │       └── pagination.blade.php
│   ├── home/
│   │   └── index.blade.php
│   ├── stories/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── chapters/
│   │   └── show.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── profile/
│   │   └── index.blade.php
│   ├── library/
│   │   └── index.blade.php
│   └── admin/
│       ├── dashboard.blade.php
│       ├── stories/
│       ├── chapters/
│       ├── genres/
│       ├── users/
│       ├── coin-packages/
│       ├── transactions/
│       ├── comments/
│       └── statistics/
├── css/
│   ├── app.css
│   ├── reader.css
│   └── admin.css
└── js/
    └── app.js
```

Có thể đề xuất điều chỉnh cách chia file giao diện nhưng không được làm thay đổi Model, Migration hoặc cấu trúc Database.

## 7. Quy định dữ liệu

Frontend được phép sử dụng dữ liệu giả lập cho:

- Tên truyện, ảnh bìa và thông tin hiển thị đã được nhóm trưởng duyệt. Không tự thêm vai trò hoặc luồng Author.
- Mô tả, danh sách và nội dung chương.
- Lượt xem, đánh giá, bình luận.
- Hồ sơ người đọc, tủ sách, lịch sử đọc và coin minh họa.

Dữ liệu giả lập phải được quản lý tách biệt để thuận tiện thay thế bằng dữ liệu thật sau này.

**Không được:**

- Truy vấn MySQL.
- Sửa Database.
- Tạo Model mới phục vụ dữ liệu giả lập.
- Tự quyết định trạng thái nghiệp vụ chính thức.

## 8. Quy định chức năng

Trong giai đoạn dựng UI chưa tích hợp nghiệp vụ thật, các thành phần có thể trình bày bằng dữ liệu mẫu:

- Logo có thể điều hướng về trang chủ.
- Menu có thể điều hướng giữa các trang mẫu.
- Tìm kiếm, lọc và phân trang chỉ trình bày giao diện.
- Đăng nhập, đăng ký và giao diện Admin chỉ trình bày giao diện.
- Bình luận, thống kê, đơn nạp và giao dịch chỉ hiển thị minh họa.
- Tủ sách, xu, gói nạp và giao dịch sử dụng dữ liệu giả lập.
- Điều hướng chương có thể chuyển giữa các trang chương mẫu.

Không xử lý dữ liệu hoặc nghiệp vụ thực tế.

## 9. Quy định phối hợp Backend - Database

Frontend không được tự ý:

1. Chỉnh sửa Model.
2. Chỉnh sửa Migration.
3. Thay đổi Database.
4. Đặt tên hoặc thay đổi các trường dữ liệu chính thức.
5. Xây dựng API.
6. Triển khai nghiệp vụ.
7. Tự quyết định cấu trúc dữ liệu thật.

Khi cần thêm trang hoặc thành phần giao diện, Frontend có thể đề xuất với nhóm trưởng.

Khi cần dữ liệu thật, Frontend phải chờ Backend cung cấp cấu trúc dữ liệu và cách truyền dữ liệu.

Trước khi tích hợp, phải có hợp đồng giao tiếp đủ rõ và được nhóm trưởng thống nhất: chức năng, lựa chọn Route web/Blade hay API, method, request, validation, authentication/authorization, response, lỗi và các quy tắc cần thiết. Không tự tạo endpoint/schema hoặc kết nối trước khi hợp đồng được thống nhất. Laravel Blade/MVC đã chốt, nhưng chưa có quyết định rằng mọi chức năng phải dùng REST API.

**Nhóm trưởng Backend - Database là người quyết định cuối cùng về kiến trúc, dữ liệu và nghiệp vụ hệ thống.**

## 10. Quy trình triển khai bắt buộc

| Giai đoạn | Công việc | Kết quả |
|---|---|---|
| 1 | Xây dựng layout và thành phần dùng chung | Nền tảng giao diện thống nhất |
| 2 | Xây dựng các giao diện chức năng chính | Khách/Người đọc tra cứu và đọc; Admin quản lý nội dung; tài khoản và xu/VIP |
| 3 | Chạy website và gửi nhóm trưởng duyệt | Được đánh giá trực tiếp |
| 4 | Hoàn thiện giao diện chức năng phụ | Thư viện, lịch sử, thông báo, tùy chỉnh, bình luận và thống kê |
| 5 | Responsive | Hoạt động tốt trên Mobile |
| 6 | Kiểm tra và bàn giao | Giao diện toàn hệ thống hoàn chỉnh |

Không triển khai đồng loạt tất cả các trang ngay từ đầu.

## 11. Tiêu chí nghiệm thu

- Đầy đủ giao diện theo tác nhân Khách, Người đọc và Admin trong phạm vi nghiệp vụ đã chốt.
- Dark Theme nhất quán.
- Có layout dùng chung.
- Có dữ liệu và hình ảnh mẫu.
- Các trang điều hướng được qua URL mẫu.
- Không có lỗi giao diện nghiêm trọng trên Desktop.
- Responsive Mobile hoạt động tốt.
- Không tràn nội dung, vỡ ảnh hoặc mất bố cục.
- Chạy trực tiếp trong dự án Laravel.
- Không ảnh hưởng Backend và Database.
- Được nhóm trưởng duyệt.

## 12. Chỉ thị bắt đầu

Frontend bắt đầu bằng việc xây dựng layout chung Dark Theme, hoàn thiện Header và Footer, sau đó thiết kế trang chủ.

Phải chạy trực tiếp trên website Laravel để nhóm trưởng kiểm tra. Chỉ sau khi trang chủ được duyệt mới tiếp tục nhân rộng phong cách sang các trang còn lại.

**Frontend phụ trách toàn bộ giao diện. Có thể triển khai giao diện theo thứ tự ưu tiên, nhưng chỉ tích hợp nghiệp vụ thật sau khi có hợp đồng Backend-Frontend được thống nhất.**

---

## 13. Hướng dẫn dành cho AI

Khi hỗ trợ công việc Frontend AoiBara, AI phải:

- Đọc tài liệu này trước khi đề xuất hoặc chỉnh sửa mã nguồn Frontend.
- Tuân thủ công nghệ, phạm vi và quy chuẩn đã được phê duyệt.
- Xây dựng giao diện Khách, Người đọc và Admin theo nghiệp vụ đã chốt; không xây dựng Author hoặc Super Admin.
- Không chỉnh sửa Model, Migration, Database hoặc tự xây dựng API.
- Phân biệt dữ liệu giả lập với dữ liệu chính thức.
- Không tự ý thay đổi quyết định của nhóm trưởng Backend - Database.
- Triển khai đúng thứ tự, ưu tiên hoàn thiện trang chủ để duyệt trước.
- Nếu yêu cầu mới xung đột với tài liệu này, phải nêu rõ xung đột và chờ xác nhận thay vì tự ý thay đổi.

- Không xử lý nghiệp vụ xu, thanh toán, mở khóa VIP hay phân quyền trong trình duyệt. Hiển thị dữ liệu mẫu chỉ nhằm minh họa giao diện.

**Nguồn quyết định:** Văn bản bàn giao trung tâm và `DECISION_UPDATE_2026-11-30.md`.
