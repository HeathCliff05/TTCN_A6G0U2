<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DemoSeeder extends Seeder
{
    private const ACCOUNTS = [
        'admin@example.com' => ['Quản trị viên', 'admin', 'active'],
        'reader1@example.com' => ['Minh Anh', 'reader', 'active'],
        'reader2@example.com' => ['Quốc Huy', 'reader', 'active'],
        'reader3@example.com' => ['Ngọc Mai', 'reader', 'active'],
        'locked@example.com' => ['Tài khoản bị khóa', 'reader', 'locked'],
    ];

    // 8 truyện đầu bao phủ đủ 2 trạng thái hiển thị x 4 tình trạng phát hành.
    private const STORY_STATES = [
        ['visible', 'completed'],
        ['visible', 'ongoing'],
        ['visible', 'paused'],
        ['visible', 'discontinued'],
        ['hidden', 'completed'],
        ['hidden', 'ongoing'],
        ['hidden', 'paused'],
        ['hidden', 'discontinued'],
    ];

    private function storyStatus(int $index): array
    {
        [$visibility, $publication] = self::STORY_STATES[$index % count(self::STORY_STATES)];

        return [
            'visibility_status' => $visibility,
            'publication_status' => $publication,
        ];
    }

    // Khi chạy lại, chỉ thay mô tả mẫu trùng nội dung chương đầu.
    private function updateDemoStories(array $books): void
    {
        $admin = User::where('email', 'admin@example.com')->where('role', 'admin')->first();

        if (! $admin) {
            $this->command?->warn('Không tìm thấy Admin mẫu. Bỏ qua cập nhật.');

            return;
        }

        $updated = DB::transaction(function () use ($admin, $books): int {
            $count = 0;

            foreach ($books as $book) {
                $story = $admin->createdStories()
                    ->where('title', $book['title'])
                    ->where('cover_image', $book['cover'])
                    ->where('author_name', $book['author'])
                    ->lockForUpdate()
                    ->first();

                // So sánh chính xác để không ghi đè phần giới thiệu đã chỉnh sửa.
                if ($story && $story->description === $book['chapters'][0]['content']) {
                    $story->update(['description' => $book['description']]);
                    $count++;
                }
            }

            return $count;
        });

        $this->command?->info("Đã cập nhật mô tả $updated truyện mẫu.");
    }

    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('Dữ liệu mẫu chỉ dành cho môi trường local.');
        }

        $books = json_decode(file_get_contents(__DIR__.'/demo-stories.json'), true, flags: JSON_THROW_ON_ERROR);

        if (User::whereIn('email', array_keys(self::ACCOUNTS))->exists()) {
            $this->updateDemoStories($books);

            return;
        }

        $password = Str::random(16);

        DB::transaction(function () use ($books, $password): void {
            foreach (self::ACCOUNTS as $email => [$name, $role, $status]) {
                $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
                $user->role = $role;
                $user->status = $status;
                $user->save();
            }

            $admin = User::where('email', 'admin@example.com')->firstOrFail();

            foreach ($books as $index => $book) {
                if (! is_file(public_path($book['cover']))) {
                    throw new RuntimeException('Thiếu ảnh bìa '.$book['cover']);
                }

                $story = $admin->createdStories()->create([
                    'title' => $book['title'],
                    'author_name' => $book['author'],
                    'description' => $book['description'],
                    'cover_image' => $book['cover'],
                    ...$this->storyStatus($index),
                ]);

                foreach ($book['genres'] as $name) {
                    $genre = Genre::firstOrCreate(['name' => $name], ['status' => 'active']);
                    $story->genres()->attach($genre->id);
                }

                foreach ($book['chapters'] as $index => $chapter) {
                    $story->chapters()->create([
                        'title' => $chapter['title'],
                        'chapter_number' => $index + 1,
                        'content' => $chapter['content'],
                        'is_vip' => false,
                        'coin_price' => 0,
                        'views_count' => 0,
                        'status' => 'published',
                    ]);
                }
            }
        });

        $this->command?->info('Đã tạo 5 tài khoản, 15 truyện và 75 chương miễn phí.');
        $this->command?->line('Mật khẩu chung của 5 tài khoản demo (chỉ hiển thị lần này): '.$password);
    }
}
