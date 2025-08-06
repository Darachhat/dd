<?php

namespace App\Http\Controllers;

use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function design(Request $request)
    {
        $subcategory = $request->get('subcategory', 'all');

        $query = Project::with('media')->byCategory(CategoryEnum::DESIGN);

        if ($subcategory !== 'all') {
            try {
                $subcategoryEnum = DesignSubcategoryEnum::from($subcategory);
                $query->bySubcategory($subcategoryEnum);
            } catch (\ValueError $e) {
                return redirect()->route('design')->with('error', 'Invalid subcategory selected.');
            }
        }

        $projects = $query->latest()->paginate(20);

        // Transform projects to include media URLs
        $projects->getCollection()->transform(function ($project) {
            return [
                'id' => $project->id,
                'title' => $project->title,
                'description' => $project->description,
                'category' => $project->category,
                'subcategory' => $project->subcategory,
                'is_featured' => $project->is_featured,
                'images' => $project->getMediaUrls('images'),
                'videos' => $project->getMediaUrls('videos'),
                'first_image' => $project->getFirstMedia('images')?->getUrl(),
                'first_image_thumb' => $project->getFirstMedia('images')?->getUrl('thumb'),
            ];
        });

        return Inertia::render('Design', [
            'projects' => $projects,
            'currentSubcategory' => $subcategory,
            'subcategoryOptions' => DesignSubcategoryEnum::options(),
            'categoryInfo' => [
                'title' => 'Our Design Works',
                'description' => CategoryEnum::DESIGN->description(),
            ],
        ]);
    }

    public function video()
    {
        $projects = Project::with('media')
            ->byCategory(CategoryEnum::VIDEO)
            ->latest()
            ->paginate(20);

        $projects->getCollection()->transform(function ($project) {
            return [
                'id' => $project->id,
                'title' => $project->title,
                'description' => $project->description,
                'category' => $project->category,
                'is_featured' => $project->is_featured,
                'images' => $project->getMediaUrls('images'),
                'videos' => $project->getMediaUrls('videos'),
                'first_video' => $project->getFirstMedia('videos')?->getUrl(),
                'first_image' => $project->getFirstMedia('images')?->getUrl(),
                'first_image_thumb' => $project->getFirstMedia('images')?->getUrl('thumb'),
            ];
        });

        return Inertia::render('Video', [
            'projects' => $projects,
            'categoryInfo' => [
                'title' => 'Video Projects',
                'description' => CategoryEnum::VIDEO->description(),
            ],
        ]);
    }

    public function website()
    {
        $projects = Project::with('media')
            ->byCategory(CategoryEnum::WEBSITE)
            ->latest()
            ->paginate(20);

        $projects->getCollection()->transform(function ($project) {
            return [
                'id' => $project->id,
                'title' => $project->title,
                'description' => $project->description,
                'category' => $project->category,
                'is_featured' => $project->is_featured,
                'images' => $project->getMediaUrls('images'),
                'videos' => $project->getMediaUrls('videos'),
                'first_image' => $project->getFirstMedia('images')?->getUrl(),
                'first_image_thumb' => $project->getFirstMedia('images')?->getUrl('thumb'),
            ];
        });

        return Inertia::render('Website', [
            'projects' => $projects,
            'categoryInfo' => [
                'title' => 'Website Designs',
                'description' => CategoryEnum::WEBSITE->description(),
            ],
        ]);
    }
}
