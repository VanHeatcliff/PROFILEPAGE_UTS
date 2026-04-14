<?php

namespace App\Http\Controllers;

use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::featured()
            ->take(3)
            ->get();

        return view('home', compact('featuredProjects'));
    }
}