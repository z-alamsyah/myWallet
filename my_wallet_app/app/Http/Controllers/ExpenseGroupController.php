<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseGroupController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $expenseGroups = ExpenseGroup::withCount('expenses')
            ->withSum('expenses', 'amount')
            ->orderBy('name')
            ->get();
        
        return view('expense-groups.index', compact('user', 'wallet', 'expenseGroups'));
    }

    public function create()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        
        return view('expense-groups.create', compact('user', 'wallet'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:expense_groups,name',
            'description' => 'nullable|string|max:255',
        ]);

        ExpenseGroup::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('expense-groups.index')
            ->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $expenseGroup = ExpenseGroup::findOrFail($id);
        
        $expenseCount = $expenseGroup->expenses()->withTrashed()->count();
        
        if ($expenseCount > 0) {
            return back()
                ->withErrors(['delete' => 'Kategori ini sudah digunakan ' . $expenseCount . ' pengeluaran dan tidak dapat dihapus.']);
        }
        
        $expenseGroup->delete();

        return redirect()
            ->route('expense-groups.index')
            ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
