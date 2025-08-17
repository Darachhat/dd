<?php

namespace App\Http\Controllers;

use App\Data\PaginatedResponseData;
use App\Data\ProjectData;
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

        // Convert to DTOs
        $projectsData = PaginatedResponseData::fromPaginator($projects);

        return Inertia::render('Design', [
            'projects' => $projectsData,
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

        $projectsData = PaginatedResponseData::fromPaginator($projects, ProjectData::class);

        return Inertia::render('Video', [
            'projects' => $projectsData,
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

        $projectsData = PaginatedResponseData::fromPaginator($projects, ProjectData::class);

        return Inertia::render('Website', [
            'projects' => $projects,
            'categoryInfo' => [
                'title' => 'Website Designs',
                'description' => CategoryEnum::WEBSITE->description(),
            ],
        ]);
    }
}
