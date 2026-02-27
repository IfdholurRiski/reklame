<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'blog')->get();
        $query = Blog::where('status', 'published')->latest('published_at');

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $blogs = $query->with('category')->paginate(9);
        return view('blog.index', compact('blogs', 'categories'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $related = Blog::where('status', 'published')
            ->where('id', '!=', $blog->id)
            ->latest()->take(3)->get();
        return view('blog.show', compact('blog', 'related'));
    }
}