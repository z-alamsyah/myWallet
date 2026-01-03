<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseGroup;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        
        $query = $wallet->expenses()->with('expenseGroup');
        
        if ($request->has('expense_group_id') && $request->expense_group_id) {
            $query->where('expense_group_id', $request->expense_group_id);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('search') && $request->search) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }
        
        $expenses = $query->orderBy('created_at', 'desc')->paginate(20);
        $expenseGroups = ExpenseGroup::all();
        
        $totalExpenses = $query->sum('amount');
        
        return view('expenses.index', compact('user', 'wallet', 'expenses', 'expenseGroups', 'totalExpenses'));
    }

    public function create()
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $expenseGroups = ExpenseGroup::all();
        
        return view('expenses.create', compact('user', 'wallet', 'expenseGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:1000',
                function ($attribute, $value, $fail) {
                    $wallet = auth()->user()->wallet;
                    if ($value > $wallet->balance) {
                        $fail('Jumlah pengeluaran melebihi saldo yang tersedia!');
                    }
                },
            ],
            'expense_group_id' => 'required|exists:expense_groups,id',
            'description' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $wallet = $user->wallet;

        DB::transaction(function () use ($validated, $wallet) {
            $expense = Expense::create([
                'wallet_id' => $wallet->id,
                'expense_group_id' => $validated['expense_group_id'],
                'amount' => $validated['amount'],
                'reference' => 'EXP-' . strtoupper(Str::random(10)),
                'description' => $validated['description'] ?? null,
            ]);

            $wallet->decrement('balance', $validated['amount']);
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dicatat. Saldo telah dikurangi.');
    }

    public function show($id)
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $expense = $wallet->expenses()->withTrashed()->findOrFail($id);
        
        return view('expenses.show', compact('user', 'wallet', 'expense'));
    }

    public function edit($id)
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $expense = $wallet->expenses()->findOrFail($id);
        $expenseGroups = ExpenseGroup::all();
        
        return view('expenses.edit', compact('user', 'wallet', 'expense', 'expenseGroups'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'expense_group_id' => 'required|exists:expense_groups,id',
            'description' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $wallet = $user->wallet;
        $expense = $wallet->expenses()->findOrFail($id);
        
        $amountDifference = $validated['amount'] - $expense->amount;
        
        DB::transaction(function () use ($validated, $wallet, $expense, $amountDifference) {
            $expense->update([
                'expense_group_id' => $validated['expense_group_id'],
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? null,
            ]);
            
            if ($amountDifference != 0) {
                if ($amountDifference > 0) {
                    if ($wallet->balance < $amountDifference) {
                        throw new \Exception('Saldo tidak mencukupi untuk perubahan jumlah');
                    }
                    $wallet->decrement('balance', $amountDifference);
                } else {
                    $wallet->increment('balance', abs($amountDifference));
                }
            }
        });

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Pengeluaran berhasil diupdate.');
    }

    public function destroy($id)
    {
        $user = auth()->user();
        $wallet = $user->wallet;
        $expense = $wallet->expenses()->findOrFail($id);

        DB::transaction(function () use ($wallet, $expense) {
            $expense->delete();
            $wallet->increment('balance', $expense->amount);
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus. Saldo telah dikembalikan.');
    }
}
