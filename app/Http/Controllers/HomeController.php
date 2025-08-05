<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        return Inertia::render('Home', [
            'featuredProjects' => $featuredProjects
        ]);
    }
}
