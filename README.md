# TTCN_A6G0U2
Nền tảng đọc truyện trực tuyến đa phương tiện

## Chạy AoiBara trên máy

Cần PHP 8.3 trở lên, Composer và MySQL. Nếu dùng Laragon trên Windows, bật MySQL rồi mở Terminal của Laragon.

1. Clone repo, vào thư mục `AoiBara` (thư mục có file `artisan`) và chạy `composer install`.
2. Nếu chưa có `.env`, sao chép `.env.example` thành `.env`. Tạo một database MySQL trống, rồi sửa phần kết nối trong `.env` cho khớp với máy của bạn. Ví dụ nếu đặt tên database là `aoibara_local`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aoibara_local
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Quay lại terminal và chạy:

   ```sh
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   php artisan serve
   ```

   Chỉ chạy `key:generate` khi cài mới và `APP_KEY` đang trống. Mở [http://127.0.0.1:8000](http://127.0.0.1:8000).

Muốn có sẵn dữ liệu để thử, chạy `php artisan db:seed` trong môi trường local. Muốn bắt đầu với database trống thì bỏ qua. Nếu cần build lại CSS/JS bằng Vite, cài Node.js rồi chạy `npm install` và `npm run build`.

Không cần Railway để chạy local. Chỉ khi thử nạp xu mới cần cấu hình VNPAY Sandbox riêng; không dùng thông tin thanh toán thật và không đưa `.env` lên Git.
