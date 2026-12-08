<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UiPolishRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_page_fills_all_nine_grid_slots_with_featured_lead_and_styled_pagination(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);
        $author = User::factory()->create(['role' => 'admin']);
        $category = Category::firstOrCreate(['slug' => 'dewasa'], ['name' => 'Dewasa']);

        for ($i = 1; $i <= 15; $i++) {
            Article::create([
                'title' => "Artikel Uji {$i}",
                'slug' => "artikel-uji-{$i}",
                'content' => '<p>Konten artikel kesehatan uji.</p>',
                'status' => 'published',
                'user_id' => $author->id,
                'category_id' => $category->id,
            ]);
        }

        $response = $this->actingAs($user)->get(route('articles.public.index'));

        $response->assertOk()
            ->assertSee('Artikel Pilihan')
            ->assertSee('shadow-[0_4px_12px_rgba(11,99,87,0.28)]', false);

        $viewArticles = $response->viewData('articles');
        $featured = $response->viewData('featuredArticle');

        $this->assertNotNull($featured);
        $this->assertCount(9, $viewArticles->items());
        $this->assertFalse(collect($viewArticles->items())->pluck('id')->contains($featured->id));
    }

    public function test_bmi_result_stays_hidden_until_user_submits_calculate_form(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);

        DB::table('weight_histories')->insert([
            'user_id' => $user->id,
            'height' => 170,
            'weight' => 65,
            'bmi' => 22.5,
            'bmi_category' => 'Ideal',
            'notes' => 'Pertahankan pola hidup sehat',
            'recorded_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('kalkulator.public.index'))
            ->assertOk()
            ->assertSee('Hasil BMI Akan Muncul di Sini')
            ->assertDontSee('id="bmiValue"', false);

        $this->actingAs($user)
            ->followingRedirects()
            ->post(route('kalkulator'), [
                'gender' => 'Pria',
                'tinggi' => 170,
                'berat' => 65,
            ])
            ->assertOk()
            ->assertSee('id="bmiValue"', false)
            ->assertSee('22.5');
    }

    public function test_dashboard_map_and_premium_payment_logos_render(): void
    {
        $user = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="helavio-page-transition"', false)
            ->assertSee('helavio-map', false)
            ->assertSee('server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map', false)
            ->assertSee('photon.komoot.io/api/', false);

        $this->actingAs($user)
            ->get(route('premium.register'))
            ->assertOk()
            ->assertSee('images/payments/qris.svg', false)
            ->assertSee('images/payments/gopay.webp', false)
            ->assertSee('images/payments/ovo.svg', false)
            ->assertSee('images/payments/dana.svg', false)
            ->assertSee('images/payments/bca.svg', false)
            ->assertSee('images/payments/mandiri.svg', false)
            ->assertSee('images/payments/bri.svg', false)
            ->assertSee('images/payments/bni.svg', false);
    }
}
