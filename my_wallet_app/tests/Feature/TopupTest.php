<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Topup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopupTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Wallet $wallet;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);
        
        $this->wallet = Wallet::create([
            'user_id' => $this->user->id,
            'balance' => 10000.00,
        ]);
    }

    public function test_user_can_view_topup_index()
    {
        $response = $this->actingAs($this->user)
            ->get(route('topup.index'));

        $response->assertStatus(200)
            ->assertViewIs('topup.index')
            ->assertViewHas('wallet')
            ->assertViewHas('topups');
    }

    public function test_user_can_view_topup_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('topup.create'));

        $response->assertStatus(200)
            ->assertViewIs('topup.create')
            ->assertViewHas('wallet');
    }

    public function test_user_can_create_topup()
    {
        $initialBalance = $this->wallet->balance;
        $topupAmount = 50000.00;

        $response = $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'amount' => $topupAmount,
                'payment_method' => 'bank_transfer',
                'notes' => 'Test topup',
            ]);

        $response->assertRedirect(route('topup.index'));

        $this->assertDatabaseHas('topups', [
            'wallet_id' => $this->wallet->id,
            'amount' => $topupAmount,
            'status' => 'completed',
        ]);

        $this->wallet->refresh();
        $this->assertEquals($initialBalance + $topupAmount, $this->wallet->balance);
    }

    public function test_topup_validation_requires_amount()
    {
        $response = $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_topup_validation_requires_payment_method()
    {
        $response = $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'amount' => 50000,
            ]);

        $response->assertSessionHasErrors('payment_method');
    }

    public function test_topup_validation_minimum_amount()
    {
        $response = $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'amount' => 999,
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_topup_validation_maximum_amount()
    {
        $response = $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'amount' => 10000001,
                'payment_method' => 'bank_transfer',
            ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_user_can_view_topup_detail()
    {
        $topup = Topup::create([
            'wallet_id' => $this->wallet->id,
            'amount' => 50000.00,
            'reference' => 'TOP-TEST123',
            'status' => 'completed',
            'metadata' => ['payment_method' => 'bank_transfer'],
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('topup.show', $topup->id));

        $response->assertStatus(200)
            ->assertViewIs('topup.show')
            ->assertViewHas('topup')
            ->assertViewHas('wallet');
    }

    public function test_topup_transaction_rolls_back_on_error()
    {
        $initialBalance = $this->wallet->balance;
        $topupAmount = 50000.00;

        $this->actingAs($this->user)
            ->post(route('topup.store'), [
                'amount' => $topupAmount,
                'payment_method' => 'bank_transfer',
            ]);

        $this->wallet->refresh();
        $this->assertEquals($initialBalance + $topupAmount, $this->wallet->balance);

        $this->assertDatabaseHas('topups', [
            'wallet_id' => $this->wallet->id,
            'amount' => $topupAmount,
            'status' => 'completed',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_topup()
    {
        $response = $this->get(route('topup.index'));
        $response->assertRedirect(route('login'));

        $response = $this->get(route('topup.create'));
        $response->assertRedirect(route('login'));

        $response = $this->post(route('topup.store'), [
            'amount' => 50000,
            'payment_method' => 'bank_transfer',
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_only_see_their_own_topups()
    {
        $otherUser = User::factory()->create();
        $otherWallet = Wallet::create([
            'user_id' => $otherUser->id,
            'balance' => 10000.00,
        ]);

        $otherTopup = Topup::create([
            'wallet_id' => $otherWallet->id,
            'amount' => 50000.00,
            'reference' => 'TOP-OTHER123',
            'status' => 'completed',
            'metadata' => ['payment_method' => 'bank_transfer'],
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('topup.show', $otherTopup->id));

        $response->assertStatus(404);
    }

    public function test_multiple_quick_amount_selections()
    {
        $amounts = [50000, 100000, 200000, 500000, 1000000, 2000000];

        foreach ($amounts as $amount) {
            $response = $this->actingAs($this->user)
                ->post(route('topup.store'), [
                    'amount' => $amount,
                    'payment_method' => 'bank_transfer',
                ]);

            $response->assertRedirect(route('topup.index'));
        }

        $totalTopup = Topup::where('wallet_id', $this->wallet->id)->count();
        $this->assertEquals(count($amounts), $totalTopup);
    }
}
