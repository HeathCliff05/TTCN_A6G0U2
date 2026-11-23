# FRONTEND SPECIFICATION – AOIBARA

**Trạng thái:** APPROVED  
**Phiên bản:** Chốt triển khai đợt 1  
**Phạm vi:** Reader Frontend  
**Nền tảng:** Laravel Full-stack MVC

## 1. Mục tiêu triển khai

Xây dựng giao diện người đọc AoiBara chạy trực tiếp trên dự án Laravel hiện tại.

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

Chỉ triển khai nhóm Người đọc, gồm 6 nhóm trang:

1. **Trang chủ:** Header, banner, truyện đề xuất, truyện mới cập nhật, truyện phổ biến, thể loại và Footer.
2. **Danh sách truyện:** Danh sách dạng lưới, lọc, sắp xếp, thể loại và phân trang.
3. **Chi tiết truyện:** Bìa, tên truyện, tác giả, thể loại, giới thiệu, thông tin, danh sách chương, đánh giá và bình luận minh họa.
4. **Đọc chương:** Tên truyện, tên chương, nội dung mẫu, điều hướng chương trước/sau và thiết lập hiển thị chữ.
5. **Đăng nhập và đăng ký:** Form đăng nhập, đăng ký và giao diện quên mật khẩu minh họa.
6. **Trang cá nhân và tủ sách:** Thông tin tài khoản mẫu, ảnh đại diện, tủ sách, lịch sử đọc và thông tin coin minh họa.

Không triển khai giao diện quản trị, tác giả hoặc các nhóm người dùng khác trong đợt này.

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
│   │   └── reader.blade.php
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
│   └── library/
│       └── index.blade.php
├── css/
│   ├── app.css
│   └── reader.css
└── js/
    └── app.js
```

Có thể đề xuất điều chỉnh cách chia file giao diện nhưng không được làm thay đổi Model, Migration hoặc cấu trúc Database.

## 7. Quy định dữ liệu

Frontend được phép sử dụng dữ liệu giả lập cho:

- Tên truyện, tác giả, ảnh bìa.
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

Các thành phần trong đợt 1 chỉ cần thể hiện giao diện:

- Logo có thể điều hướng về trang chủ.
- Menu có thể điều hướng giữa các trang mẫu.
- Tìm kiếm, lọc và phân trang chỉ trình bày giao diện.
- Đăng nhập, đăng ký chỉ hiển thị form.
- Bình luận chỉ hiển thị minh họa.
- Tủ sách sử dụng dữ liệu giả lập.
- Coin chỉ hiển thị thông tin minh họa.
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

**Nhóm trưởng Backend - Database là người quyết định cuối cùng về kiến trúc, dữ liệu và nghiệp vụ hệ thống.**

## 10. Quy trình triển khai bắt buộc

| Giai đoạn | Công việc | Kết quả |
|---|---|---|
| 1 | Xây dựng layout chung Dark Theme | Layout nền tảng |
| 2 | Hoàn thiện Header và Footer | Thành phần dùng chung |
| 3 | Thiết kế trang chủ | Trang chủ hoàn chỉnh |
| 4 | Chạy website và gửi nhóm trưởng duyệt | Được đánh giá trực tiếp |
| 5 | Triển khai các trang còn lại sau khi duyệt | Hoàn thiện 6 nhóm trang |
| 6 | Responsive | Hoạt động tốt trên Mobile |
| 7 | Kiểm tra và bàn giao | Website giao diện tĩnh hoàn chỉnh |

Không triển khai đồng loạt tất cả các trang ngay từ đầu.

## 11. Tiêu chí nghiệm thu

- Đầy đủ 6 nhóm trang.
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

**Phạm vi Frontend đợt 1 đã được chốt. Frontend được phép triển khai độc lập, không cần chờ Backend hoàn thành quan hệ 12 Model. Backend tiếp tục triển khai độc lập.**

---

## 13. Hướng dẫn dành cho AI

Khi hỗ trợ công việc Frontend AoiBara, AI phải:

- Đọc tài liệu này trước khi đề xuất hoặc chỉnh sửa mã nguồn Frontend.
- Tuân thủ công nghệ, phạm vi và quy chuẩn đã được phê duyệt.
- Không tự mở rộng phạm vi sang Admin, Author hoặc nghiệp vụ Backend.
- Không chỉnh sửa Model, Migration, Database hoặc tự xây dựng API.
- Phân biệt dữ liệu giả lập với dữ liệu chính thức.
- Không tự ý thay đổi quyết định của nhóm trưởng Backend - Database.
- Triển khai đúng thứ tự, ưu tiên hoàn thiện trang chủ để duyệt trước.
- Nếu yêu cầu mới xung đột với tài liệu này, phải nêu rõ xung đột và chờ xác nhận thay vì tự ý thay đổi.

**Nguồn quyết định:** Chỉ thị triển khai Frontend AoiBara – Chốt triển khai đợt 1.
