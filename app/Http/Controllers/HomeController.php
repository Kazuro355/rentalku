<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        $items = Item::with('category')
            ->where('status', 'available')
            ->latest()
            ->paginate(12);

        return view('home', compact('categories', 'items'));
    }

    public function catalog()
    {
        $categories = Category::all();
        $items = Item::with('category')
            ->where('status', 'available')
            ->when(request('category'), fn($q) => $q->where('category_id', request('category')))
            ->when(request('search'), fn($q) => $q->where('name', 'like', '%' . request('search') . '%'))
            ->paginate(12);

        return view('catalog', compact('categories', 'items'));
    }

    public function itemDetail($id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('item-detail', compact('item'));
    }
}
