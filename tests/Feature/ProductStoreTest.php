<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_price_returns_validation_error(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('products.create'))
            ->post(route('products.store'), [
                'name' => 'Valid product name',
                'brand' => 'ValidBrand',
                'category_id' => $category->id,
                'price' => null,
                'weight' => 10,
                'description' => 'A valid description',
            ]);

        $response
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['price']);
    }

    public function test_valid_price_is_stored_in_cents(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Valid product name',
                'brand' => 'ValidBrand',
                'category_id' => $category->id,
                'price' => 19.99,
                'weight' => 10,
                'description' => 'A valid description',
            ]);

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Valid product name',
            'price' => 1999,
        ]);
    }
}
