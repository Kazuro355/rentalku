<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        $items = Item::with('category')
            ->where('status', 'available')
            ->where('review_status', 'approved')
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12);

        return view('home', compact('categories', 'items'));
    }

    public function catalog()
    {
        $categories = Category::all();
        $items = Item::with('category')
            ->where('status', 'available')
            ->where('review_status', 'approved')
            ->where('stock', '>', 0)
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('search'), fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
            ->paginate(12);

        if ($items->lastPage() > 0 && $items->currentPage() > $items->lastPage()) {
            return redirect()->route('catalog', array_merge(request()->except('page'), [
                'page' => $items->lastPage(),
            ]));
        }

        return view('catalog', compact('categories', 'items'));
    }

    public function itemDetail($id)
    {
        $item = Item::with(['category', 'reviews.user'])
            ->where('status', 'available')
            ->where('review_status', 'approved')
            ->where('stock', '>', 0)
            ->findOrFail($id);
        return view('item-detail', compact('item'));
    }
}
