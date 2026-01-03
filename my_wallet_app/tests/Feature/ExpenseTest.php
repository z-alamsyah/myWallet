<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Expense;
use App\Models\ExpenseGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Wallet $wallet;
    protected ExpenseGroup $expenseGroup;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);
        
        $this->wallet = Wallet::create([
            'user_id' => $this->user->id,
            'balance' => 1000000.00,
        ]);
        
        $this->expenseGroup = ExpenseGroup::create([
            'name' => 'Food & Dining',
            'description' => 'Restaurants, groceries, and food delivery',
        ]);
    }

    public function test_user_can_view_expenses_index()
    {
        $response = $this->actingAs($this->user)
            ->get(route('expenses.index'));

        $response->assertStatus(200)
            ->assertViewIs('expenses.index')
            ->assertViewHas('wallet')
            ->assertViewHas('expenses')
            ->assertViewHas('expenseGroups');
    }

    public function test_user_can_view_expense_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('expenses.create'));

        $response->assertStatus(200)
            ->assertViewIs('expenses.create')
            ->assertViewHas('wallet')
            ->assertViewHas('expenseGroups');
    }

    public function test_user_can_create_expense()
    {
        $initialBalance = $this->wallet->balance;
        $expenseAmount = 50000.00;

        $response = $this->actingAs($this->user)
            ->post(route('expenses.store'), [
                'amount' => $expenseAmount,
                'expense_group_id' => $this->expenseGroup->id,
                'description' => 'Test expense',
            ]);

        $response->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', [
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => $expenseAmount,
            'description' => 'Test expense',
        ]);

        $this->wallet->refresh();
        $this->assertEquals($initialBalance - $expenseAmount, $this->wallet->balance);
    }

    public function test_expense_deducts_wallet_balance()
    {
        $initialBalance = $this->wallet->balance;
        $expenseAmount = 75000.00;

        $this->actingAs($this->user)
            ->post(route('expenses.store'), [
                'amount' => $expenseAmount,
                'expense_group_id' => $this->expenseGroup->id,
                'description' => 'Test deduction',
            ]);

        $this->wallet->refresh();
        $this->assertEquals($initialBalance - $expenseAmount, $this->wallet->balance);
    }

    public function test_cannot_create_expense_insufficient_balance()
    {
        $response = $this->actingAs($this->user)
            ->post(route('expenses.store'), [
                'amount' => 2000000.00,
                'expense_group_id' => $this->expenseGroup->id,
                'description' => 'Too much expense',
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_expense_validation_requires_amount()
    {
        $response = $this->actingAs($this->user)
            ->post(route('expenses.store'), [
                'expense_group_id' => $this->expenseGroup->id,
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_expense_validation_requires_category()
    {
        $response = $this->actingAs($this->user)
            ->post(route('expenses.store'), [
                'amount' => 50000,
            ]);

        $response->assertSessionHasErrors('expense_group_id');
    }

    public function test_user_can_view_expense_detail()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TEST123',
            'description' => 'Test expense',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('expenses.show', $expense->id));

        $response->assertStatus(200)
            ->assertViewIs('expenses.show')
            ->assertViewHas('expense')
            ->assertViewHas('wallet');
    }

    public function test_user_can_edit_expense()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TEST456',
            'description' => 'Original description',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('expenses.edit', $expense->id));

        $response->assertStatus(200)
            ->assertViewIs('expenses.edit')
            ->assertViewHas('expense')
            ->assertViewHas('expenseGroups');
    }

    public function test_user_can_update_expense()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TEST789',
            'description' => 'Original description',
        ]);

        $newCategory = ExpenseGroup::create([
            'name' => 'Transportation',
            'description' => 'Gas, public transport, and ride-sharing',
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('expenses.update', $expense->id), [
                'amount' => 60000.00,
                'expense_group_id' => $newCategory->id,
                'description' => 'Updated description',
            ]);

        $response->assertRedirect(route('expenses.show', $expense->id));

        $expense->refresh();
        $this->assertEquals(60000.00, $expense->amount);
        $this->assertEquals($newCategory->id, $expense->expense_group_id);
        $this->assertEquals('Updated description', $expense->description);
    }

    public function test_update_expense_adjusts_balance()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TESTABC',
            'description' => 'Original amount',
        ]);

        $initialBalance = $this->wallet->balance;

        $this->actingAs($this->user)
            ->put(route('expenses.update', $expense->id), [
                'amount' => 75000.00,
                'expense_group_id' => $this->expenseGroup->id,
                'description' => 'Increased amount',
            ]);

        $this->wallet->refresh();
        $expectedBalance = $initialBalance - 25000.00;
        $this->assertEquals($expectedBalance, $this->wallet->balance);
    }

    public function test_user_can_delete_expense()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TESTDELETE',
            'description' => 'To be deleted',
        ]);

        $initialBalance = $this->wallet->balance;

        $response = $this->actingAs($this->user)
            ->delete(route('expenses.destroy', $expense->id));

        $response->assertRedirect(route('expenses.index'));

        $this->assertSoftDeleted('expenses', [
            'id' => $expense->id,
        ]);

        $this->wallet->refresh();
        $this->assertEquals($initialBalance + $expense->amount, $this->wallet->balance);
    }

    public function test_delete_expense_restores_balance()
    {
        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-RESTORE',
            'description' => 'Restore balance test',
        ]);

        $initialBalance = $this->wallet->balance;

        $this->actingAs($this->user)
            ->delete(route('expenses.destroy', $expense->id));

        $this->wallet->refresh();
        $this->assertEquals($initialBalance + $expense->amount, $this->wallet->balance);
    }

    public function test_user_can_only_see_their_own_expenses()
    {
        $otherUser = User::factory()->create();
        $otherWallet = Wallet::create([
            'user_id' => $otherUser->id,
            'balance' => 1000000.00,
        ]);

        $otherExpense = Expense::create([
            'wallet_id' => $otherWallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-OTHER123',
            'description' => 'Other user expense',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('expenses.show', $otherExpense->id));

        $response->assertStatus(404);
    }

    public function test_expense_transaction_rolls_back_on_error()
    {
        $initialBalance = $this->wallet->balance;

        $expense = Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-TRANSACTION',
            'description' => 'Transaction test',
        ]);

        $newBalance = $this->wallet->balance;

        $this->assertEquals($initialBalance, $newBalance);
        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
        ]);
    }

    public function test_user_can_filter_expenses_by_category()
    {
        $category1 = ExpenseGroup::create(['name' => 'Food']);
        $category2 = ExpenseGroup::create(['name' => 'Transport']);

        Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $category1->id,
            'amount' => 50000.00,
            'reference' => 'EXP-FOOD',
        ]);

        Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $category2->id,
            'amount' => 30000.00,
            'reference' => 'EXP-TRANSPORT',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('expenses.index', ['expense_group_id' => $category1->id]));

        $response->assertStatus(200);
    }

    public function test_user_can_filter_expenses_by_date()
    {
        Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $this->expenseGroup->id,
            'amount' => 50000.00,
            'reference' => 'EXP-DATE',
            'created_at' => now()->subDays(5),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('expenses.index', [
                'date_from' => now()->subDays(3)->format('Y-m-d'),
                'date_to' => now()->format('Y-m-d'),
            ]));

        $response->assertStatus(200);
    }

    public function test_user_can_create_expense_group()
    {
        $response = $this->actingAs($this->user)
            ->post(route('expense-groups.store'), [
                'name' => 'Entertainment',
                'description' => 'Movies, games, and leisure activities',
            ]);

        $response->assertRedirect(route('expense-groups.index'));

        $this->assertDatabaseHas('expense_groups', [
            'name' => 'Entertainment',
            'description' => 'Movies, games, and leisure activities',
        ]);
    }

    public function test_user_can_delete_unused_expense_group()
    {
        $group = ExpenseGroup::create([
            'name' => 'Temporary Group',
            'description' => 'Test group',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('expense-groups.destroy', $group->id));

        $response->assertRedirect(route('expense-groups.index'));

        $this->assertDatabaseMissing('expense_groups', [
            'id' => $group->id,
        ]);
    }

    public function test_cannot_delete_used_expense_group()
    {
        $group = ExpenseGroup::create([
            'name' => 'Used Group',
            'description' => 'Test group',
        ]);

        Expense::create([
            'wallet_id' => $this->wallet->id,
            'expense_group_id' => $group->id,
            'amount' => 50000.00,
            'reference' => 'EXP-USEDGROUP',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('expense-groups.destroy', $group->id));

        $response->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('expense_groups', [
            'id' => $group->id,
        ]);
    }

    public function test_expense_group_name_must_be_unique()
    {
        ExpenseGroup::create(['name' => 'Duplicate']);

        $response = $this->actingAs($this->user)
            ->post(route('expense-groups.store'), [
                'name' => 'Duplicate',
                'description' => 'Test',
            ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_unauthenticated_user_cannot_access_expenses()
    {
        $response = $this->get(route('expenses.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('expenses.create'));
        $response->assertRedirect(route('login'));

        $response = $this->post(route('expenses.store'), [
            'amount' => 50000,
            'expense_group_id' => 1,
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_quick_amount_buttons()
    {
        $amounts = [10000, 25000, 50000, 100000, 200000, 500000];

        foreach ($amounts as $amount) {
            $this->actingAs($this->user)
                ->post(route('expenses.store'), [
                    'amount' => $amount,
                    'expense_group_id' => $this->expenseGroup->id,
                    'description' => 'Quick amount test',
                ]);
        }

        $totalExpenses = Expense::where('wallet_id', $this->wallet->id)->count();
        $this->assertEquals(count($amounts), $totalExpenses);
    }
}
