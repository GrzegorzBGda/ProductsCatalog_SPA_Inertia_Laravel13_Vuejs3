<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = Category::factory()->count(10)->create();

        User::factory()
            ->count(5)
            ->has(
                Product::factory(10)->state(function () use ($categories) {
                    return ['category_id' => $categories->random()->id];
                })
            )
            ->create();
    }
}
