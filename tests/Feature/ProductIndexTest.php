<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_are_paginated(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory(15)->for($user)->create(['category_id' => $category->id]);

        $this->actingAs($user)
            ->get(route('products.index', ['page' => 2]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Index', false)
                ->has('products.data', 5)
                ->where('products.meta.current_page', 2)
                ->where('products.meta.last_page', 2)
                ->where('products.meta.total', 15)
                ->where('products.meta.per_page', 10)
                ->has('products.meta.links')
            );
    }

    public function test_products_per_page_can_be_changed(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory(30)->for($user)->create(['category_id' => $category->id]);

        $this->actingAs($user)
            ->get(route('products.index', ['per_page' => 5]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Index', false)
                ->has('products.data', 5)
                ->where('products.meta.per_page', 5)
                ->where('products.meta.last_page', 6)
                ->where('products.meta.total', 30)
            );

        $this->actingAs($user)
            ->get(route('products.index', ['per_page' => 25]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Index', false)
                ->has('products.data', 25)
                ->where('products.meta.per_page', 25)
                ->where('products.meta.last_page', 2)
                ->where('products.meta.total', 30)
            );
    }

    public function test_invalid_per_page_falls_back_to_default(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory(12)->for($user)->create(['category_id' => $category->id]);

        $this->actingAs($user)
            ->get(route('products.index', ['per_page' => 999]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Index', false)
                ->has('products.data', 10)
                ->where('products.meta.per_page', 10)
            );
    }

    public function test_products_can_be_searched_by_name_brand_or_category(): void
    {
        $user = User::factory()->create();
        $electronics = Category::factory()->create(['name' => 'Electronics']);
        $kitchen = Category::factory()->create(['name' => 'Kitchen']);

        Product::factory()->for($user)->create([
            'category_id' => $electronics->id,
            'name' => 'Wireless headphones',
            'brand' => 'North Audio',
        ]);
        Product::factory()->for($user)->create([
            'category_id' => $kitchen->id,
            'name' => 'Ceramic mug set',
            'brand' => 'Home Form',
        ]);

        $this->actingAs($user)
            ->get(route('products.index', ['search' => 'headphones']))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Index', false)
                ->has('products.data', 1)
                ->where('products.data.0.name', 'Wireless headphones')
                ->where('filters.search', 'headphones')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['search' => 'Home Form']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 1)
                ->where('products.data.0.brand', 'Home Form')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['search' => 'Kitchen']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 1)
                ->where('products.data.0.category.name', 'Kitchen')
            );
    }

    public function test_search_does_not_include_other_users_products(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Electronics']);

        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Visible headphones',
            'brand' => 'North Audio',
        ]);
        Product::factory()->for($otherUser)->create([
            'category_id' => $category->id,
            'name' => 'Hidden headphones',
            'brand' => 'North Audio',
        ]);

        $this->actingAs($user)
            ->get(route('products.index', ['search' => 'headphones']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 1)
                ->where('products.data.0.name', 'Visible headphones')
            );
    }

    public function test_products_can_be_sorted_by_each_column(): void
    {
        $user = User::factory()->create();
        $alpha = Category::factory()->create(['name' => 'Alpha']);
        $zeta = Category::factory()->create(['name' => 'Zeta']);

        $first = Product::factory()->for($user)->create([
            'category_id' => $zeta->id,
            'name' => 'Zulu item',
            'brand' => 'Brand Z',
            'price' => 30,
            'weight' => 9,
        ]);
        $second = Product::factory()->for($user)->create([
            'category_id' => $alpha->id,
            'name' => 'Alpha item',
            'brand' => 'Brand A',
            'price' => 10,
            'weight' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'id', 'direction' => 'asc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.id', $first->id)
                ->where('products.data.1.id', $second->id)
                ->where('filters.sort', 'id')
                ->where('filters.direction', 'asc')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'name', 'direction' => 'asc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.name', 'Alpha item')
                ->where('products.data.1.name', 'Zulu item')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'category', 'direction' => 'asc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.category.name', 'Alpha')
                ->where('products.data.1.category.name', 'Zeta')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'price', 'direction' => 'desc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.name', 'Zulu item')
                ->where('products.data.1.name', 'Alpha item')
            );

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'weight', 'direction' => 'asc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.name', 'Alpha item')
                ->where('products.data.1.name', 'Zulu item')
            );
    }

    public function test_search_and_sort_can_be_combined(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Electronics']);

        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Zulu headphones',
            'brand' => 'North Audio',
            'price' => 40,
        ]);
        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Alpha headphones',
            'brand' => 'North Audio',
            'price' => 20,
        ]);
        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Ceramic mug',
            'brand' => 'Home Form',
            'price' => 10,
        ]);

        $this->actingAs($user)
            ->get(route('products.index', [
                'search' => 'headphones',
                'sort' => 'name',
                'direction' => 'asc',
            ]))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 2)
                ->where('products.data.0.name', 'Alpha headphones')
                ->where('products.data.1.name', 'Zulu headphones')
                ->where('filters.search', 'headphones')
                ->where('filters.sort', 'name')
                ->where('filters.direction', 'asc')
            );
    }

    public function test_invalid_sort_falls_back_to_latest(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Older product',
            'created_at' => now()->subMinute(),
        ]);
        Product::factory()->for($user)->create([
            'category_id' => $category->id,
            'name' => 'Newer product',
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('products.index', ['sort' => 'drop-table']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.name', 'Newer product')
                ->where('filters.sort', '')
            );
    }
}
