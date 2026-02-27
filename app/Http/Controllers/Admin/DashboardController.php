<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Contact;
use App\Models\QuoteRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'   => Product::count(),
            'portfolios' => Portfolio::count(),
            'contacts'   => Contact::where('is_read', false)->count(),
            'quotes'     => QuoteRequest::where('is_read', false)->count(),
        ];

        $latestQuotes   = QuoteRequest::with('product')->latest()->take(5)->get();
        $latestContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestQuotes', 'latestContacts'));
    }
}