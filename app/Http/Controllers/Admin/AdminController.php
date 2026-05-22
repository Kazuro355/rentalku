<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Payment;
use App\Models\ProviderApplication;
use App\Models\Rental;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'provider_requests' => ProviderApplication::where('status', 'pending')->count(),
            'item_reviews' => Item::where('review_status', 'pending')->count(),
            'revenue'       => Payment::where('status', 'verified')->sum('service_fee'),
        ];
        $recentRentals = Rental::with(['user', 'item'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRentals'));
    }

    // ─── Items ───────────────────────────────────────────────
    public function items()
    {
        $items = Item::with(['category', 'owner'])->latest()->paginate(15);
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
        $data['review_status'] = 'approved';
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

    public function approveItem($id)
    {
        Item::findOrFail($id)->update([
            'review_status' => 'approved',
            'status' => 'available',
            'review_notes' => null,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Barang penyedia disetujui dan tampil di katalog.');
    }

    public function rejectItem(Request $request, $id)
    {
        $request->validate(['review_notes' => 'nullable|string|max:1000']);

        Item::findOrFail($id)->update([
            'review_status' => 'rejected',
            'status' => 'unavailable',
            'review_notes' => $request->review_notes,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Barang penyedia ditolak.');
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
            ->when(request('search'), function($q) {
                $search = request('search');
                $q->where(function($sub) use ($search) {
                    $sub->where('rental_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn($i) => $i->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function rentalDetail($id)
    {
        $rental = Rental::with(['user', 'item.owner', 'payment'])->findOrFail($id);
        return view('admin.rentals.detail', compact('rental'));
    }

    public function approveRental(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);

        if ($rental->item->getAvailableStock($rental->start_date, $rental->end_date) < $rental->quantity) {
            return back()->with('error', 'Stok barang tidak cukup untuk menyetujui peminjaman ini.');
        }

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
        return DB::transaction(function () use ($id) {
            $rental = Rental::with('item')->lockForUpdate()->findOrFail($id);
            $item = Item::whereKey($rental->item_id)->lockForUpdate()->firstOrFail();

            if ($rental->status === 'active') {
                return back()->with('success', 'Status sudah Sedang Dipinjam.');
            }

            if ($rental->status !== 'approved') {
                return back()->with('error', 'Hanya peminjaman yang sudah disetujui yang bisa diaktifkan.');
            }

            if ($item->stock < $rental->quantity) {
                return back()->with('error', 'Stok barang tidak cukup untuk mengaktifkan peminjaman ini.');
            }

            $item->decrement('stock', $rental->quantity);
            $rental->update(['status' => 'active']);

            return back()->with('success', 'Status diubah ke Sedang Dipinjam. Stok barang sudah dikurangi.');
        });
    }

    public function setReturned($id)
    {
        return DB::transaction(function () use ($id) {
            $rental = Rental::with('item')->lockForUpdate()->findOrFail($id);
            $item = Item::whereKey($rental->item_id)->lockForUpdate()->firstOrFail();

            if ($rental->status === 'returned') {
                if ($rental->payment && !$rental->payment->provider_paid_at) {
                    $rental->payment->update(['provider_paid_at' => now()]);
                }

                return back()->with('success', 'Barang sudah dicatat sebagai dikembalikan. Dana penyedia sudah dicatat dikirim.');
            }

            if ($rental->status !== 'active') {
                return back()->with('error', 'Hanya peminjaman aktif yang bisa ditandai dikembalikan.');
            }

            if (!$rental->provider_return_confirmed_at) {
                return back()->with('error', 'Menunggu penyedia menginformasikan barang sudah dikembalikan.');
            }

            $item->increment('stock', $rental->quantity);
            $rental->update(['status' => 'returned', 'returned_at' => now()]);
            $rental->payment?->update(['provider_paid_at' => now()]);

            return back()->with('success', 'Barang dicatat sebagai dikembalikan. Stok sudah ditambahkan dan dana penyedia dicatat sudah dikirim.');
        });
    }

    // ─── Payments ────────────────────────────────────────────
    public function payments()
    {
        $payments = Payment::with(['rental.user', 'rental.item.owner'])->latest()->paginate(15);
        return view('admin.payments', compact('payments'));
    }

    public function providerPayouts()
    {
        $baseQuery = Payment::with(['rental.user', 'rental.item.category', 'rental.item.owner'])
            ->where('status', 'verified')
            ->whereNull('provider_paid_at')
            ->whereHas('rental.item', fn($query) => $query->whereNotNull('user_id'));

        $heldPayments = (clone $baseQuery)->get();
        $readyPayments = $heldPayments->filter(fn($payment) => $payment->rental?->provider_return_confirmed_at || $payment->rental?->status === 'returned');
        $waitingPayments = $heldPayments->reject(fn($payment) => $payment->rental?->provider_return_confirmed_at || $payment->rental?->status === 'returned');

        $stats = [
            'held_total' => $heldPayments->sum('provider_amount'),
            'ready_total' => $readyPayments->sum('provider_amount'),
            'waiting_total' => $waitingPayments->sum('provider_amount'),
            'paid_total' => Payment::whereNotNull('provider_paid_at')->sum('provider_amount'),
        ];

        $itemSummaries = $heldPayments
            ->groupBy(fn($payment) => $payment->rental->item_id)
            ->map(function ($payments) {
                $item = $payments->first()->rental->item;

                return [
                    'item' => $item,
                    'transactions' => $payments->count(),
                    'units' => $payments->sum(fn($payment) => $payment->rental->quantity),
                    'held_total' => $payments->sum('provider_amount'),
                    'ready_total' => $payments->filter(fn($payment) => $payment->rental->provider_return_confirmed_at || $payment->rental->status === 'returned')->sum('provider_amount'),
                    'waiting_total' => $payments->reject(fn($payment) => $payment->rental->provider_return_confirmed_at || $payment->rental->status === 'returned')->sum('provider_amount'),
                ];
            })
            ->sortByDesc('held_total')
            ->values();

        $payments = (clone $baseQuery)
            ->when(request('status') === 'ready', fn($query) => $query->whereHas('rental', fn($rental) => $rental->whereNotNull('provider_return_confirmed_at')->orWhere('status', 'returned')))
            ->when(request('status') === 'waiting', fn($query) => $query->whereHas('rental', fn($rental) => $rental->whereNull('provider_return_confirmed_at')->where('status', '!=', 'returned')))
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->whereHas('rental', function ($rental) use ($search) {
                    $rental->where('rental_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($user) => $user->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn($item) => $item->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.provider-payouts', compact('stats', 'itemSummaries', 'payments'));
    }

    public function reviews()
    {
        $reviews = Review::with(['user', 'item.category'])->latest()->paginate(20);
        return view('admin.reviews', compact('reviews'));
    }

    public function verifyPayment(Request $request, $id)
    {
        $payment = Payment::with('rental')->findOrFail($id);
        $data = $request->validate([
            'service_fee' => 'nullable|numeric|min:0|max:' . $payment->amount,
        ]);

        return DB::transaction(function () use ($payment, $data) {
            $payment = Payment::with('rental')->lockForUpdate()->findOrFail($payment->id);
            $rental = Rental::whereKey($payment->rental_id)->lockForUpdate()->firstOrFail();
            $item = Item::whereKey($rental->item_id)->lockForUpdate()->firstOrFail();

            if ($rental->status !== 'approved') {
                return back()->with('error', 'Pembayaran hanya bisa diverifikasi untuk peminjaman yang sudah disetujui.');
            }

            if ($item->stock < $rental->quantity) {
                return back()->with('error', 'Stok barang tidak cukup untuk memulai peminjaman ini.');
            }

            $serviceFee = $data['service_fee'] ?? round($payment->amount * 0.1);

            $payment->update([
                'status' => 'verified',
                'service_fee' => $serviceFee,
                'provider_amount' => $payment->amount - $serviceFee,
                'verified_at' => now(),
            ]);

            $item->decrement('stock', $rental->quantity);
            $rental->update([
                'status' => 'active',
                'delivery_status' => 'ready_to_ship',
            ]);

            return back()->with('success', 'Pembayaran diverifikasi. Status menjadi Sedang Dipinjam dan stok barang sudah dikurangi.');
        });
    }

    public function rejectPayment(Request $request, $id)
    {
        Payment::findOrFail($id)->update(['status' => 'rejected', 'notes' => $request->notes]);
        return back()->with('success', 'Pembayaran ditolak.');
    }

    // ─── Users ───────────────────────────────────────────────
    public function users()
    {
        $users = User::whereIn('role', ['user', 'provider'])->withCount('rentals')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function providerApplications()
    {
        $applications = ProviderApplication::with('user')->latest()->paginate(15);
        return view('admin.provider-applications', compact('applications'));
    }

    public function approveProviderApplication(Request $request, $id)
    {
        $application = ProviderApplication::with('user')->findOrFail($id);

        $application->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
        ]);

        $application->user->update([
            'role' => 'provider',
            'store_name' => $application->store_name,
            'store_description' => $application->store_description,
        ]);

        return back()->with('success', 'Pengajuan penyedia disetujui.');
    }

    public function rejectProviderApplication(Request $request, $id)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:1000']);

        ProviderApplication::findOrFail($id)->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan penyedia ditolak.');
    }
}
