<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReadingViewTest extends TestCase
{
    private User $reader;
    private Chapter $chapter;
    private string $path;

    protected function setUp(): void
    {
        parent::setUp();

        // Chạy migration chỉ trên SQLite trong bộ nhớ của lần test này.
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'cache.default' => 'database',
            'cache.stores.database.connection' => 'sqlite',
            'session.driver' => 'array',
        ]);
        DB::purge('sqlite');
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        foreach (glob(database_path('migrations/*.php')) as $file) {
            (require $file)->up();
        }

        $this->freezeSecond();
        $this->reader = $this->makeUser('reader');
        $story = $this->makeUser('admin')->createdStories()->create([
            'title' => 'Truyện mẫu', 'description' => 'Mô tả', 'cover_image' => 'demo/covers/1.svg',
            'visibility_status' => 'visible', 'publication_status' => 'ongoing',
        ]);
        $this->chapter = $story->chapters()->create([
            'chapter_number' => 1, 'title' => 'Mở đầu', 'content' => 'Nội dung',
            'status' => 'published', 'is_vip' => false, 'coin_price' => 0, 'views_count' => 0,
        ]);
        $this->path = route('reading.show', [$story, $this->chapter]);
    }

    private function makeUser(string $role): User
    {
        $user = new User(['name' => $role, 'email' => uniqid().'@example.org', 'password' => 'demo']);
        $user->role = $role;
        $user->status = 'active';
        $user->save();

        return $user;
    }

    private function openChapter(User $reader): string
    {
        $page = $this->actingAs($reader)->get($this->path)->assertOk();
        $this->assertSame(1, preg_match('/const url = (".*?");/', $page->getContent(), $matches));

        return json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_history_is_immediate_but_views_require_ten_seconds_and_an_hour_between_counts(): void
    {
        $url = $this->openChapter($this->reader);
        $this->assertDatabaseCount('reading_histories', 1);
        $this->travel(9)->seconds();
        $this->postJson($url)->assertStatus(425);
        $this->assertSame(0, $this->chapter->refresh()->views_count);
        $this->travel(1)->seconds();
        $this->postJson($url)->assertNoContent();
        $this->postJson($url)->assertNoContent();
        $this->assertSame(1, $this->chapter->refresh()->views_count);

        $this->travel(3589)->seconds();
        $newUrl = $this->openChapter($this->reader);
        $this->travel(10)->seconds();
        $this->postJson($newUrl)->assertNoContent();
        $this->assertSame(1, $this->chapter->refresh()->views_count);
        $this->travel(1)->seconds();
        $this->postJson($newUrl)->assertNoContent();
        $this->assertSame(2, $this->chapter->refresh()->views_count);
        $this->assertDatabaseCount('reading_histories', 1);
    }

    public function test_signed_url_is_private_and_access_is_checked_again(): void
    {
        $url = $this->openChapter($this->reader);
        $this->travel(10)->seconds();
        $this->postJson($url.'x')->assertForbidden();
        $this->actingAs($this->makeUser('reader'))->postJson($url)->assertForbidden();
        $this->actingAs($this->chapter->story->creator)->postJson($url)->assertForbidden();
        $this->actingAs($this->reader);
        $this->chapter->update(['is_vip' => true, 'coin_price' => 10]);
        $this->postJson($url)->assertForbidden();
        $this->chapter->update(['status' => 'hidden']);
        $this->postJson($url)->assertNotFound();
        $this->assertSame(0, $this->chapter->refresh()->views_count);
    }
}
