<?php

namespace App\Http\Controllers;

use App\Models\ProviderApplication;
use Illuminate\Http\Request;

class ProviderApplicationController extends Controller
{
    public function create()
    {
        $latestApplication = auth()->user()
            ->providerApplications()
            ->latest()
            ->first();

        return view('provider.apply', compact('latestApplication'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->isProvider()) {
            return redirect()->route('provider.dashboard');
        }

        $hasPending = $user->providerApplications()
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return back()->with('success', 'Pengajuan kamu masih menunggu review admin.');
        }

        $data = $request->validate([
            'store_name' => 'required|string|max:120',
            'store_description' => 'required|string|min:20',
            'experience' => 'nullable|string|max:1000',
            'terms' => 'required|accepted',
        ], [
            'terms.accepted' => 'Kamu harus menyetujui persyaratan penyedia.',
        ]);

        ProviderApplication::create([
            'user_id' => $user->id,
            'store_name' => $data['store_name'],
            'store_description' => $data['store_description'],
            'experience' => $data['experience'] ?? null,
            'terms' => 'Menyetujui persyaratan penyedia RentalKu.',
        ]);

        return redirect()->route('provider.apply')->with('success', 'Pengajuan jadi penyedia berhasil dikirim. Tunggu admin approve ya.');
    }
}
