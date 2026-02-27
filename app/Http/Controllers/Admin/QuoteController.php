<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        $quotes = QuoteRequest::with('product')->latest()->get();
        return view('admin.quotes.index', compact('quotes'));
    }

    public function show(QuoteRequest $quote)
    {
        $quote->update(['is_read' => true]);
        return view('admin.quotes.show', compact('quote'));
    }

    public function updateStatus(Request $request, QuoteRequest $quote)
    {
        $request->validate(['status' => 'required|in:pending,processed,done']);
        $quote->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diupdate!');
    }
}