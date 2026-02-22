<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    // ─── Dashboard ──────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'total_items'   => Item::count(),
            'total_users'   => User::where('role', 'user')->count(),
            'total_rentals' => Rental::count(),
            'pending'       => Rental::where('status', 'pending')->count(),
            'active'        => Rental::where('status', 'active')->count(),
            'revenue'       => Rental::where('status', 'returned')->sum('total_price'),
        ];
        $recentRentals = Rental::with(['user', 'item'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRentals'));
    }

    // ─── Items ───────────────────────────────────────────────
    public function items()
    {
        $items = Item::with('category')->latest()->paginate(15);
        return view('admin.items.index', compact('items'));
    }

    public function createItem()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string',
            'stock'        => 'required|integer|min:1',
            'price_per_day'=> 'required|numeric|min:0',
            'condition'    => 'required|string',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);
        return redirect()->route('admin.items')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function editItem($id)
    {
        $item       = Item::findOrFail($id);
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function updateItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'stock'        => 'required|integer|min:0',
            'price_per_day'=> 'required|numeric|min:0',
            'status'       => 'required|in:available,unavailable',
            'image'        => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);
        return redirect()->route('admin.items')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroyItem($id)
    {
        Item::findOrFail($id)->delete();
        return back()->with('success', 'Barang berhasil dihapus.');
    }

    // ─── Categories ──────────────────────────────────────────
    public function categories()
    {
        $categories = Category::withCount('items')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100', 'icon' => 'nullable|string']);
        Category::create($request->only('name', 'icon', 'description'));
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroyCategory($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    // ─── Rentals ─────────────────────────────────────────────
    public function rentals()
    {
        $rentals = Rental::with(['user', 'item'])
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->latest()
            ->paginate(15);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function rentalDetail($id)
    {
        $rental = Rental::with(['user', 'item', 'payment'])->findOrFail($id);
        return view('admin.rentals.detail', compact('rental'));
    }

    public function approveRental(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);
        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function rejectRental(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update([
            'status'      => 'rejected',
            'admin_notes' => $request->admin_notes,
        ]);
        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function setActive($id)
    {
        Rental::findOrFail($id)->update(['status' => 'active']);
        return back()->with('success', 'Status diubah ke Sedang Dipinjam.');
    }

    public function setReturned($id)
    {
        Rental::findOrFail($id)->update(['status' => 'returned', 'returned_at' => now()]);
        return back()->with('success', 'Barang dicatat sebagai dikembalikan.');
    }

    // ─── Payments ────────────────────────────────────────────
    public function payments()
    {
        $payments = Payment::with(['rental.user', 'rental.item'])->latest()->paginate(15);
        return view('admin.payments', compact('payments'));
    }

    public function verifyPayment($id)
    {
        Payment::findOrFail($id)->update(['status' => 'verified', 'verified_at' => now()]);
        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    public function rejectPayment(Request $request, $id)
    {
        Payment::findOrFail($id)->update(['status' => 'rejected', 'notes' => $request->notes]);
        return back()->with('success', 'Pembayaran ditolak.');
    }

    // ─── Users ───────────────────────────────────────────────
    public function users()
    {
        $users = User::where('role', 'user')->withCount('rentals')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }
}
