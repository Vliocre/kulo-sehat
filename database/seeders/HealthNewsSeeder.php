<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class HealthNewsSeeder extends Seeder
{
    public function run(): void
    {
        $entries = json_decode(file_get_contents(database_path('seeders/data/health-news-2026-12.json')), true, 512, JSON_THROW_ON_ERROR);
        $assetPath = database_path('seeders/assets/health-news');
        $photos = json_decode(file_get_contents($assetPath.'/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
        $author = User::where('role', 'admin')->first();
        if (! $author || count($entries) !== 20) {
            throw new RuntimeException('Import memerlukan akun admin dan tepat 20 berita.');
        }

        // The topic determines the photograph; photographs are explicitly illustrative.
        $photoMap = [1, 0, 3, 4, 7, 0, 2, 6, 7, 7, 0, 7, 3, 0, 0, 4, 0, 7, 0, 7];
        foreach ($photos as $photo) {
            $bytes = file_get_contents($assetPath.'/'.$photo['file']);
            if (! getimagesizefromstring($bytes)) {
                throw new RuntimeException('Foto artikel tidak valid.');
            }
            Storage::disk('public')->put('articles/health-news/'.$photo['file'], $bytes);
        }

        DB::transaction(function () use ($entries, $photos, $author, $photoMap): void {
            foreach ($entries as $index => $entry) {
                $category = Category::where('slug', $entry['category'])->firstOrFail();
                $photo = $photos[$photoMap[$index]];
                $content = implode("\n", array_map(fn ($text) => '<p>'.e($text).'</p>', $entry['paragraphs']));
                $content .= '<h2>Sumber berita</h2><p>Ringkasan redaksi Helavio berdasarkan rilis <a href="'.e($entry['source']).'" target="_blank" rel="noopener noreferrer">'.e($entry['publisher']).'</a>, terbit '.e($entry['date']).'. Disusun pada 1 Desember 2026.</p>';
                $content .= '<p><small>Foto ilustrasi: <a href="'.e($photo['url']).'" target="_blank" rel="noopener noreferrer">Unsplash</a>, digunakan berdasarkan <a href="https://unsplash.com/license" target="_blank" rel="noopener noreferrer">Unsplash License</a>. Foto bukan dokumentasi peristiwa dalam berita.</small></p>';
                Article::firstOrCreate(
                    ['slug' => 'berita-2026-'.Str::slug($entry['title'])],
                    ['title' => $entry['title'], 'content' => $content,
                        'image' => 'articles/health-news/'.$photo['file'], 'status' => 'published',
                        'user_id' => $author->id, 'category_id' => $category->id]
                );
            }
        });
        $this->command?->info('20 berita kesehatan siap; artikel yang sudah ada tidak ditimpa.');
    }
}
