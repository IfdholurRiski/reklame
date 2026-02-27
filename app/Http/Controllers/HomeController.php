<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
{
    $services = Service::where('is_active', true)->orderBy('order')->get();
    $portfolios = Portfolio::where('is_active', true)->orderBy('order')->take(6)->get();
    $blogs = Blog::where('status', 'published')->latest('published_at')->take(3)->get();
    $team = \App\Models\TeamMember::where('is_active', true)->orderBy('order')->get();
    return view('home', compact('services', 'portfolios', 'blogs', 'team'));
}

    public function services()
    {
        $services = Service::where('is_active', true)->orderBy('order')->get();
        return view('services', compact('services'));
    }

    public function about()
    {
        $team = \App\Models\TeamMember::where('is_active', true)->orderBy('order')->get();
        return view('about', compact('team'));
    }
}
