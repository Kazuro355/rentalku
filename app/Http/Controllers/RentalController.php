<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{

    public function create($itemId)
    {
        $item = Item::findOrFail($itemId);
        abort_if($item->status !== 'available', 404);
        return view('user.rental-form', compact('item'));
    }

    public function store(Request $request, $itemId)
    {
        $item = Item::findOrFail($itemId);

        $request->validate([
            'quantity'   => 'required|integer|min:1|max:' . $item->stock,
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
            'notes'      => 'nullable|string|max:500',
        ]);

        $startDate    = $request->start_date;
        $endDate      = $request->end_date;
        $duration     = (int) now()->parse($startDate)->diffInDays($endDate);
        $available    = $item->getAvailableStock($startDate, $endDate);

        if ($available < $request->quantity) {
            return back()->withErrors(['quantity' => "Stok tersedia hanya $available untuk tanggal tersebut."]);
        }

        $rental = Rental::create([
            'user_id'      => Auth::id(),
            'item_id'      => $item->id,
            'rental_code'  => Rental::generateCode(),
            'quantity'     => $request->quantity,
            'start_date'   => $startDate,
            'end_date'     => $endDate,
            'duration_days'=> $duration,
            'total_price'  => $item->price_per_day * $request->quantity * $duration,
            'notes'        => $request->notes,
        ]);

        return redirect()->route('rentals.show', $rental->id)
            ->with('success', 'Peminjaman berhasil diajukan! Kode: ' . $rental->rental_code);
    }

    public function index()
    {
        $rentals = Rental::with('item')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.my-rentals', compact('rentals'));
    }

    public function show($id)
    {
        $rental = Rental::with(['item', 'payment'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.rental-detail', compact('rental'));
    }

    public function cancel($id)
    {
        $rental = Rental::where('user_id', Auth::id())
            ->whereIn('status', ['pending'])
            ->findOrFail($id);

        $rental->update(['status' => 'cancelled']);

        return back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    public function uploadPayment(Request $request, $id)
    {
        $rental = Rental::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->findOrFail($id);

        $request->validate([
            'proof_image' => 'required|image|max:2048',
            'method'      => 'required|in:transfer,cash,qris',
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::updateOrCreate(
            ['rental_id' => $rental->id],
            [
                'amount'      => $rental->total_price,
                'method'      => $request->method,
                'proof_image' => $path,
                'status'      => 'pending',
            ]
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}
