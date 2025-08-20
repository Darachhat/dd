<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Modern Poster Design',
                'description' => 'Creative and eye-catching poster for marketing',
                'category' => 'Design',
                'subcategory' => 'posters',
                'is_featured' => true,
            ],
            [
                'title' => 'Corporate Banner',
                'description' => 'Professional banner for business events',
                'category' => 'Design',
                'subcategory' => 'banners',
                'is_featured' => true,
            ],
            [
                'title' => 'Social Media Pack',
                'description' => 'Complete social media graphics package',
                'category' => 'Design',
                'subcategory' => 'social-media',
                'is_featured' => false,
            ],
            [
                'title' => 'Product Promo Video',
                'description' => 'Engaging product promotional video',
                'category' => 'Video',
                'is_featured' => true,
            ],
            [
                'title' => 'E-commerce Website',
                'description' => 'Modern e-commerce website design',
                'category' => 'Website',
                'is_featured' => true,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
