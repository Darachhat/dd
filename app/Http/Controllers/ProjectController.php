<?php

namespace App\Http\Controllers;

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

        $projects = ProjectData::collect($query->latest()->paginate(20));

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
        $projects = ProjectData::collect(
            Project::with('media')
                ->byCategory(CategoryEnum::VIDEO)
                ->latest()
                ->paginate(20)
        );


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
        $projects = ProjectData::collect(
            Project::with('media')
                ->byCategory(CategoryEnum::WEBSITE)
                ->latest()
                ->paginate(20)
        );

        return Inertia::render('Website', [
            'projects' => $projects,
            'categoryInfo' => [
                'title' => 'Website Designs',
                'description' => CategoryEnum::WEBSITE->description(),
            ],
        ]);
    }
}
