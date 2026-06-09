<?php

declare(strict_types=1);

use App\Models\Loan;
use App\Models\User;
use App\Models\Repayment;
use Illuminate\Support\Carbon;

test('outstanding balance calculation and accessors work as expected', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'loan_amount' => 10000.00,
        'status' => 'approved',
    ]);

    expect($loan->total_repaid)->toBe(0.0);
    expect($loan->outstanding_balance)->toBe(10000.0);
    expect($loan->remaining_amount)->toBe(10000.0);
    expect($loan->repayment_percentage)->toBe(0.0);
    expect($loan->is_completed)->toBeFalse();

    Repayment::create([
        'loan_id' => $loan->id,
        'amount' => 3000.00,
        'payment_date' => now(),
    ]);

    $loan->refresh();

    expect($loan->total_repaid)->toBe(3000.0);
    expect($loan->outstanding_balance)->toBe(7000.0);
    expect($loan->remaining_amount)->toBe(7000.0);
    expect($loan->repayment_percentage)->toBe(30.0);
    expect($loan->is_completed)->toBeFalse();
});

test('repayment reduces outstanding balance via web controller', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'loan_amount' => 10000.00,
        'status' => 'approved',
    ]);

    $response = $this->post(route('repayments.store', $loan), [
        'amount' => 4000,
    ]);

    $response->assertRedirect();
    $loan->refresh();

    expect($loan->total_repaid_amount)->toEqual(4000.0);
    expect($loan->outstanding_balance)->toEqual(6000.0);
});

test('repayment cannot exceed remaining outstanding balance', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'loan_amount' => 5000.00,
        'status' => 'approved',
    ]);

    // First repayment of 4000
    $this->post(route('repayments.store', $loan), ['amount' => 4000]);

    // Second repayment of 2000 (exceeds outstanding balance of 1000)
    $response = $this->post(route('repayments.store', $loan), ['amount' => 2000]);

    $response->assertSessionHasErrors(['amount']);
    $loan->refresh();

    expect($loan->total_repaid_amount)->toEqual(4000.0);
    expect($loan->outstanding_balance)->toEqual(1000.0);
});

test('loan status automatically changes to completed when outstanding balance hits zero', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'loan_amount' => 10000.00,
        'status' => 'approved',
    ]);

    Carbon::setTestNow(now());

    $this->post(route('repayments.store', $loan), ['amount' => 10000]);
    $loan->refresh();

    expect($loan->status)->toBe('completed');
    expect($loan->completed_at)->not->toBeNull();
    expect($loan->outstanding_balance)->toEqual(0.0);
    expect($loan->is_completed)->toBeTrue();
});

test('admin can view customer profile with exact loan stats', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);

    $loan1 = Loan::factory()->create([
        'user_id' => $customer->id,
        'loan_amount' => 5000,
        'status' => 'approved',
    ]);
    
    $loan2 = Loan::factory()->create([
        'user_id' => $customer->id,
        'loan_amount' => 10000,
        'status' => 'completed',
    ]);

    Repayment::create([
        'loan_id' => $loan1->id,
        'amount' => 2000,
        'payment_date' => now(),
    ]);

    $this->actingAs($admin);

    $response = $this->get(route('admin.customers.show', $customer));
    $response->assertOk()
        ->assertViewIs('admin.customers.show')
        ->assertSee($customer->name)
        ->assertSee('₹15,000.00') // total borrowed: 5000 + 10000
        ->assertSee('₹12,000.00') // total repaid: 2000 + 10000 (auto-completed is fully repaid)
        ->assertSee('₹3,000.00'); // total outstanding: 3000
});

test('admin can view loan lifecycle detail page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);

    $loan = Loan::factory()->create([
        'user_id' => $customer->id,
        'loan_amount' => 8000,
        'status' => 'approved',
    ]);

    Repayment::create([
        'loan_id' => $loan->id,
        'amount' => 3000,
        'payment_date' => now(),
    ]);

    $this->actingAs($admin);

    $response = $this->get(route('admin.loans.show', $loan));
    $response->assertOk()
        ->assertViewIs('admin.loans.show')
        ->assertSee($customer->name)
        ->assertSee('₹8,000.00')
        ->assertSee('₹3,000.00')
        ->assertSee('₹5,000.00');
});
