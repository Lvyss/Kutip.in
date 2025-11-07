<?php
// app/Http/Controllers/Admin/QuoteController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Category;
use App\Models\Source;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function pending()
    {
        $quotes = Quote::where('status', 'pending')
            ->with(['user', 'source', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.quotes.pending', compact('quotes'));
    }

    public function approved()
    {
        $quotes = Quote::where('status', 'approved')
            ->with(['user', 'source', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.quotes.approved', compact('quotes'));
    }

    public function rejected()
    {
        $quotes = Quote::where('status', 'rejected')
            ->with(['user', 'source', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.quotes.rejected', compact('quotes'));
    }

public function approve(Quote $quote)
{
    $quote->update(['status' => 'approved']);
    
    return back()->with('success', 'Quote approved successfully!');
}

public function reject(Quote $quote)
{
    $quote->update(['status' => 'rejected']);
    
    return back()->with('success', 'Quote rejected successfully!');
}

public function destroy(Quote $quote)
{
    $quote->delete();
    
    return back()->with('success', 'Quote deleted successfully!');
}

    public function edit(Quote $quote)
    {
        $categories = Category::all();
        $sources = Source::all();
        
        return view('admin.quotes.edit', compact('quote', 'categories', 'sources'));
    }

    public function update(Request $request, Quote $quote)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'source_id' => 'required|exists:sources,id',
            'category_id' => 'required|exists:categories,id',
            'explanation' => 'nullable|string|max:500',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $quote->update($request->all());

        return redirect()->route('admin.quotes.pending')
            ->with('success', 'Quote updated successfully!');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->action;
        $quoteIds = $request->quote_ids;

        if (!$quoteIds) {
            return back()->with('error', 'No quotes selected!');
        }

        switch ($action) {
            case 'approve':
                Quote::whereIn('id', $quoteIds)->update(['status' => 'approved']);
                $message = 'Quotes approved successfully!';
                break;
            case 'reject':
                Quote::whereIn('id', $quoteIds)->update(['status' => 'rejected']);
                $message = 'Quotes rejected successfully!';
                break;
            case 'delete':
                Quote::whereIn('id', $quoteIds)->delete();
                $message = 'Quotes deleted successfully!';
                break;
            default:
                return back()->with('error', 'Invalid action!');
        }

        return back()->with('success', $message);
    }
}
?>