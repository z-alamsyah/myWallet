<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopupController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $topups = $wallet->topups()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('topup.index', compact('user', 'wallet', 'topups'));
    }

    public function create()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        
        return view('topup.create', compact('user', 'wallet'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000|max:10000000',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $wallet = $user->wallet;

        DB::transaction(function () use ($validated, $wallet, $user) {
            $reference = 'TOP-' . strtoupper(Str::random(10));

            Topup::create([
                'wallet_id' => $wallet->id,
                'amount' => $validated['amount'],
                'reference' => $reference,
                'status' => 'completed',
                'metadata' => [
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                    'user_ip' => request()->ip(),
                ],
            ]);

            $wallet->increment('balance', $validated['amount']);
        });

        return redirect()
            ->route('topup.index')
            ->with('success', 'Topup berhasil dilakukan. Saldo anda telah ditambahkan.');
    }

    public function show($id)
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $topup = $wallet->topups()->findOrFail($id);
        
        return view('topup.show', compact('user', 'wallet', 'topup'));
    }
}
