<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::published()
            ->latest()
            ->take(3)
            ->get();

        $featuredProjects = Project::featured()
            ->take(3)
            ->get();

        return view('home', compact('latestPosts', 'featuredProjects'));
    }
}