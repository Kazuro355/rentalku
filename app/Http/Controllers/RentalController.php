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
        abort_if($item->status !== 'available' || $item->review_status !== 'approved', 404);
        return view('user.rental-form', compact('item'));
    }

    public function store(Request $request, $itemId)
    {
        $item = Item::findOrFail($itemId);
        abort_if($item->status !== 'available' || $item->review_status !== 'approved', 404);

        $hasOpenRental = Rental::where('user_id', Auth::id())
            ->where('item_id', $item->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->where('provider_status', '!=', 'rejected')
            ->exists();

        if ($hasOpenRental) {
            return back()->withErrors(['item' => 'Kamu masih punya pengajuan/peminjaman aktif untuk barang ini. Selesaikan atau batalkan dulu sebelum mengajukan lagi.']);
        }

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
            'provider_status' => $item->user_id ? 'pending' : 'none',
        ]);

        return redirect()->route('rentals.show', $rental->id)
            ->with('success', $item->user_id
                ? 'Peminjaman berhasil diajukan. Menunggu konfirmasi penyedia. Kode: ' . $rental->rental_code
                : 'Peminjaman berhasil diajukan! Kode: ' . $rental->rental_code);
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

    public function uploadReturnProof(Request $request, $id)
    {
        $rental = Rental::with('item.owner')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['active'])
            ->findOrFail($id);

        abort_if(!$rental->item->owner, 404);

        $request->validate([
            'return_proof_image' => 'required|image|max:2048',
            'return_notes' => 'nullable|string|max:500',
        ]);

        $path = $request->file('return_proof_image')->store('returns', 'public');

        $rental->update([
            'return_proof_image' => $path,
            'return_notes' => $request->return_notes,
            'return_submitted_at' => now(),
        ]);

        return back()->with('success', 'Bukti pengembalian berhasil dikirim ke penyedia.');
    }
}
