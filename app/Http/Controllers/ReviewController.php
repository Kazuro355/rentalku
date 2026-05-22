<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $itemId)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $item = Item::findOrFail($itemId);

        $hasReturnedRental = $request->user()->rentals()
            ->where('item_id', $item->id)
            ->where('status', 'returned')
            ->exists();

        if (! $hasReturnedRental) {
            return back()->with('error', 'Anda hanya bisa memberi ulasan setelah menyelesaikan peminjaman barang ini.');
        }

        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'item_id' => $item->id,
            ],
            [
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Ulasan berhasil disimpan.');
    }
}
