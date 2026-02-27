<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'portfolio')->get();
        $query = Portfolio::where('is_active', true)->orderBy('order');

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $portfolios = $query->with('category')->get();
        return view('portfolio.index', compact('portfolios', 'categories'));
    }

    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('portfolio.show', compact('portfolio'));
    }
}