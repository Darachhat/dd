<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class CategorySubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Design'  => ['posters', 'banners', 'social-media'],
            'Video'   => ['short-form', 'documentary', 'motion-graphics'],
            'Website' => ['landing-page', 'ecommerce', 'portfolio'],
        ];

        foreach ($data as $cat => $subs) {
            $category = Category::firstOrCreate(['name' => $cat], ['is_active' => true]);
            foreach ($subs as $sub) {
                Subcategory::firstOrCreate([
                    'category_id' => $category->id,
                    'name' => $sub,
                ], ['is_active' => true]);
            }
        }
    }
}
