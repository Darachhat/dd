<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function design(Request $request)
    {
        $subcategory = $request->get('subcategory', 'all');

        $query = Project::where('category', 'Design');

        if ($subcategory !== 'all') {
            $query->where('subcategory', $subcategory);
        }

        $projects = $query->latest()->paginate(20);

        return Inertia::render('Design', [
            'projects' => $projects,
            'currentSubcategory' => $subcategory
        ]);
    }

    public function video()
    {
        $projects = Project::where('category', 'Video')->latest()->paginate(20);

        return Inertia::render('Video', [
            'projects' => $projects
        ]);
    }

    public function website()
    {
        $projects = Project::where('category', 'Website')->latest()->paginate(20);

        return Inertia::render('Website', [
            'projects' => $projects
        ]);
    }
}
