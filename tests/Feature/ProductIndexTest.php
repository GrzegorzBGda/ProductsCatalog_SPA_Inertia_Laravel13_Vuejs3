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
}
