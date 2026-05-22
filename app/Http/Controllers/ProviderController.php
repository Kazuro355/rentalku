<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function dashboard()
    {
        $items = auth()->user()
            ->items()
            ->with('category')
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => auth()->user()->items()->count(),
            'pending' => auth()->user()->items()->where('review_status', 'pending')->count(),
            'approved' => auth()->user()->items()->where('review_status', 'approved')->count(),
            'rejected' => auth()->user()->items()->where('review_status', 'rejected')->count(),
            'order_pending' => $this->ownedRentals()->where('provider_status', 'pending')->count(),
            'order_pending_units' => $this->ownedRentals()->where('provider_status', 'pending')->sum('quantity'),
            'paid_orders' => $this->ownedRentals()->where('delivery_status', 'ready_to_ship')->count(),
            'paid_units' => $this->ownedRentals()->where('delivery_status', 'ready_to_ship')->sum('quantity'),
            'earnings' => $this->ownedRentals()
                ->whereHas('payment', fn($q) => $q->whereNotNull('provider_paid_at'))
                ->with('payment')
                ->get()
                ->sum(fn($rental) => $rental->payment->provider_amount),
            'held_earnings' => $this->ownedRentals()
                ->whereHas('payment', fn($q) => $q->where('status', 'verified')->whereNull('provider_paid_at'))
                ->with('payment')
                ->get()
                ->sum(fn($rental) => $rental->payment->provider_amount),
        ];

        $orders = $this->ownedRentals()
            ->with(['user', 'item.category', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('provider.dashboard', compact('items', 'stats', 'orders'));
    }

    public function createItem()
    {
        $categories = Category::orderBy('name')->get();
        return view('provider.items.create', compact('categories'));
    }

    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:20',
            'stock' => 'required|integer|min:1',
            'price_per_day' => 'required|numeric|min:0',
            'condition' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'unavailable';
        $data['review_status'] = 'pending';

        Item::create($data);

        return redirect()->route('provider.dashboard')->with('success', 'Barang berhasil dikirim ke admin untuk direview.');
    }

    public function editItem($id)
    {
        $item = $this->ownedItem($id);
        $categories = Category::orderBy('name')->get();

        return view('provider.items.edit', compact('item', 'categories'));
    }

    public function updateItem(Request $request, $id)
    {
        $item = $this->ownedItem($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'stock' => 'required|integer|min:1',
            'price_per_day' => 'required|numeric|min:0',
            'condition' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $data['status'] = 'unavailable';
        $data['review_status'] = 'pending';
        $data['review_notes'] = null;
        $data['reviewed_at'] = null;

        $item->update($data);

        return redirect()->route('provider.dashboard')->with('success', 'Perubahan barang dikirim ulang untuk review admin.');
    }

    public function destroyItem($id)
    {
        $this->ownedItem($id)->delete();
        return back()->with('success', 'Barang berhasil dihapus.');
    }

    public function approveRental(Request $request, $id)
    {
        $rental = $this->ownedRentals()
            ->where('provider_status', 'pending')
            ->findOrFail($id);

        if ($rental->item->getAvailableStock($rental->start_date, $rental->end_date) < $rental->quantity) {
            return back()->with('error', 'Stok barang tidak cukup untuk menyetujui peminjaman ini.');
        }

        $rental->update([
            'provider_status' => 'approved',
            'provider_notes' => $request->provider_notes,
            'provider_approved_at' => now(),
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Peminjaman disetujui. User sekarang bisa upload bukti pembayaran.');
    }

    public function rejectRental(Request $request, $id)
    {
        $request->validate(['provider_notes' => 'nullable|string|max:500']);

        $rental = $this->ownedRentals()
            ->where('provider_status', 'pending')
            ->findOrFail($id);

        $rental->update([
            'provider_status' => 'rejected',
            'provider_notes' => $request->provider_notes,
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function setDelivery(Request $request, $id)
    {
        $data = $request->validate([
            'delivery_estimate_days' => 'required|integer|min:1|max:30',
            'delivery_notes' => 'nullable|string|max:500',
        ]);

        $rental = $this->ownedRentals()
            ->where('delivery_status', 'ready_to_ship')
            ->findOrFail($id);

        $rental->update([
            'delivery_status' => 'shipped',
            'delivery_estimate_days' => $data['delivery_estimate_days'],
            'delivery_notes' => $data['delivery_notes'] ?? null,
            'shipped_at' => now(),
        ]);

        return back()->with('success', 'Pengiriman dicatat. User bisa melihat estimasi pengiriman.');
    }

    public function confirmReturn(Request $request, $id)
    {
        $data = $request->validate([
            'return_notes' => 'nullable|string|max:500',
        ]);

        $rental = $this->ownedRentals()
            ->where('status', 'active')
            ->findOrFail($id);

        $rental->update([
            'provider_return_notes' => $data['return_notes'] ?? null,
            'provider_return_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Info pengembalian dikirim ke admin. Stok akan kembali setelah admin approve.');
    }

    private function ownedItem($id): Item
    {
        return auth()->user()->items()->findOrFail($id);
    }

    private function ownedRentals()
    {
        return Rental::whereHas('item', fn($query) => $query->where('user_id', auth()->id()));
    }
}
