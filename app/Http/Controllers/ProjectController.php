<?php

namespace App\Http\Controllers;

use App\Data\ProjectData;
use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use App\Models\Category;
use App\Models\Project;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function category(Request $request, string $category, ?string $subcategory = null)
    {
        $categoryModel = Category::whereRaw('LOWER(name) = ?', [mb_strtolower($category)])->firstOrFail();

        $query = Project::with('media')->where('category_id', $categoryModel->id);

        $activeSubcategory = null;

        if ($subcategory){
            $subModel = Subcategory::where('category_id', $categoryModel->id)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($subcategory)])
                ->first();

            if (! $subModel){
                return redirect()
                    ->route('projects.category', ['category' => $category])
                    ->with('error', 'Invalid subcategory selected.');
            }
            $query->where('subcategory_id', $subModel->id);
            $activeSubcategory = $subModel;
        }

        $paginator = $query->latest()->paginate(20);
        $projects = ProjectData::collect($paginator);

        $subcategoryOptions = Subcategory::where('category_id', $categoryModel->id)
            ->active()
            ->orderBy('name')
            ->get()
            ->map(fn($s) => [
               'id' => $s->id,
               'name' => $s->name,
            ]);

        return Inertia::render('Projects/Category', [
            'projects' => $projects,
            'pagination' => [
              'current_page' => $paginator->currentPage(),
              'last_page' => $paginator->lastPage(),
              'per_page' => $paginator->perPage(),
              'total' => $paginator->total(),
            ],
            'currentCategory' => $categoryModel->name,
            'currentSubcategory' => $activeSubcategory?->name,
            'subcategoryOptions' => $subcategoryOptions,
            'categoryInfo' => [
                'title' => match (strtolower($categoryModel->name)) {
                    'design' => 'Our Design Works',
                    'video' => 'Video Projects',
                    'website' => 'Website Designs',
                    default => $categoryModel->name . ' Projects',
                },
                'description' => 'Project in ' . $categoryModel->name . ' category',
            ],
        ]);
    }
}
