<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_successful_response(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_homepage_returns_successful_response(): void
    {
        $product = $this->createVisibleProduct([
            'title_ua' => 'Тестова куртка smoke',
        ], hit: true);

        $this->get('/')
            ->assertOk()
            ->assertSee('ТОП ПРОДАЖІВ', false)
            ->assertSee($product->title_ua, false)
            ->assertSee(config('app.title').' | Магазин одежды', false);
    }

    public function test_admin_login_page_returns_successful_response(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_panel_is_accessible_in_production(): void
    {
        config(['app.env' => 'production']);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk();
    }

    public function test_cart_page_returns_successful_response(): void
    {
        $this->get('/cart')
            ->assertOk()
            ->assertSee('У кошику немає товарів', false);
    }

    public function test_product_page_returns_successful_response(): void
    {
        $product = $this->createVisibleProduct([
            'title_ua' => 'Тестовий товар smoke',
            'slug_ua' => 'testovyi-tovar-smoke',
        ]);

        $this->get('/product/show/'.$product->slug_ua)
            ->assertOk()
            ->assertSee($product->title_ua, false);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createVisibleProduct(array $attributes = [], bool $hit = false): Product
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(array_merge([
            'active' => true,
        ], $attributes));

        $product->categories()->attach($category->id);

        Sku::factory()->create([
            'product_id' => $product->id,
            'hit' => $hit,
            'new' => $hit,
        ]);

        return $product->fresh();
    }
}
