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

    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('Dữ liệu mẫu chỉ dành cho môi trường local.');
        }

        if (User::whereIn('email', array_keys(self::ACCOUNTS))->exists()) {
            $this->command?->warn('Email mẫu đã tồn tại. Bỏ qua toàn bộ lần seed này.');

            return;
        }

        $books = json_decode(file_get_contents(__DIR__.'/demo-stories.json'), true, flags: JSON_THROW_ON_ERROR);
        $password = Str::random(16);

        DB::transaction(function () use ($books, $password): void {
            foreach (self::ACCOUNTS as $email => [$name, $role, $status]) {
                $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
                $user->role = $role;
                $user->status = $status;
                $user->save();
            }

            $admin = User::where('email', 'admin@example.com')->firstOrFail();

            foreach ($books as $book) {
                if (! is_file(public_path($book['cover']))) {
                    throw new RuntimeException('Thiếu ảnh bìa '.$book['cover']);
                }

                $story = $admin->createdStories()->create([
                    'title' => $book['title'],
                    'author_name' => $book['author'],
                    'description' => $book['chapters'][0]['content'],
                    'cover_image' => $book['cover'],
                    'visibility_status' => 'visible',
                    'publication_status' => 'completed',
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
