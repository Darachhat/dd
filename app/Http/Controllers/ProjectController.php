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

        $query = Project::byCategory(CategoryEnum::DESIGN);

        if ($subcategory !== 'all') {
            try{
                $subcategoryEnum = DesignSubcategoryEnum::from($subcategory);
                $query->bySubcategory($subcategoryEnum);
            }  catch (\ValueError $e) {
                // Invalid subcategory, redirect to all
                return redirect()->route('design');
            }
        }

        $projects = $query->latest()->paginate(20);

        return Inertia::render('Design', [
            'projects' => $projects,
            'currentSubcategory' => $subcategory,
            'subcategoryOptions' => DesignSubcategoryEnum::options(),
        ]);
    }

    public function video()
    {
        $projects = Project::byCategory(CategoryEnum::VIDEO)->latest()->paginate(20);

        return Inertia::render('Video', [
            'projects' => $projects
        ]);
    }

    public function website()
    {
        $projects = Project::byCategory(CategoryEnum::WEBSITE)->latest()->paginate(20);

        return Inertia::render('Website', [
            'projects' => $projects
        ]);
    }
}
