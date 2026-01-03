<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        
        $recentTopups = $wallet->topups()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $recentExpenses = $wallet->expenses()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact('user', 'wallet', 'recentTopups', 'recentExpenses'));
    }
}