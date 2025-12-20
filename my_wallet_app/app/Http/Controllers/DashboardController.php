<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        
        return view('dashboard', compact('user', 'wallet'));
    }
}