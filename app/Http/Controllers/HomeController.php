<?php

namespace App\Http\Controllers;

use App\Data\ProjectData;
use App\Models\Project;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Project::where('is_featured', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        return Inertia::render('Home', [
            'featuredProjects' => ProjectData::collect($featured)
        ]);
    }
}
