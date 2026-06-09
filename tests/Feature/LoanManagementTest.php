<?php

declare(strict_types=1);

use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Carbon;

test('guest users can render the welcome page', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});

test('guest users are redirected to login when visiting dashboards', function () {
    $responseDashboard = $this->get(route('dashboard'));
    $responseDashboard->assertRedirect(route('login'));

    $responseAdminDashboard = $this->get('/admin/dashboard');
    $responseAdminDashboard->assertRedirect(route('login'));
});

test('authenticated customer can render their dashboard and list loans', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk()
        ->assertViewIs('userdashboard')
        ->assertViewHas('stats');
});

test('authenticated customer cannot access administrative routes', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $responseDashboard = $this->get(route('admin.dashboard'));
    $responseDashboard->assertForbidden();

    $responseLoans = $this->get(route('admin.loans.index'));
    $responseLoans->assertForbidden();
});

test('authenticated admin is redirected to admin dashboard when visiting customer dashboard', function () {
    $user = User::factory()->create(['role' => 'admin']);
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('admin.dashboard'));
});

test('authenticated admin can access administrative routes', function () {
    $user = User::factory()->create(['role' => 'admin']);
    $this->actingAs($user);

    $responseDashboard = $this->get(route('admin.dashboard'));
    $responseDashboard->assertOk()
        ->assertViewIs('dashboard');

    $responseLoans = $this->get(route('admin.loans.index'));
    $responseLoans->assertOk()
        ->assertViewIs('admin.loans.index');
});

test('customer can apply for a loan with valid data', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $response = $this->post(route('loans.store'), [
        'loan_amount' => 5000,
        'tenure_months' => 12,
        'purpose' => 'Business expansion',
    ]);

    $response->assertRedirect(route('loans.index'));
    $this->assertDatabaseHas('loans', [
        'user_id' => $user->id,
        'loan_amount' => 5000,
        'tenure_months' => 12,
        'purpose' => 'Business expansion',
        'status' => 'pending',
    ]);
});

test('customer cannot apply for a loan with invalid data', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    $response = $this->post(route('loans.store'), [
        'loan_amount' => 500, // min 1000
        'tenure_months' => 0, // min 1
        'purpose' => '', // required
    ]);

    $response->assertSessionHasErrors(['loan_amount', 'tenure_months', 'purpose']);
    $this->assertDatabaseCount('loans', 0);
});

test('repayments can only be submitted for approved loans', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $this->actingAs($user);

    // 1. Pending loan
    $pendingLoan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    $responsePending = $this->post(route('repayments.store', $pendingLoan), [
        'amount' => 200,
    ]);
    $responsePending->assertStatus(400);

    // 2. Rejected loan
    $rejectedLoan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'rejected',
    ]);

    $responseRejected = $this->post(route('repayments.store', $rejectedLoan), [
        'amount' => 200,
    ]);
    $responseRejected->assertStatus(400);

    // 3. Approved loan
    $approvedLoan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
        'approved_at' => now(),
    ]);

    $responseApproved = $this->post(route('repayments.store', $approvedLoan), [
        'amount' => 250,
    ]);
    $responseApproved->assertRedirect();
    $this->assertDatabaseHas('repayments', [
        'loan_id' => $approvedLoan->id,
        'amount' => 250,
    ]);
});

test('admin can approve a pending loan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $loan = Loan::factory()->create(['status' => 'pending']);

    Carbon::setTestNow(now());

    $response = $this->patch(route('admin.loans.approve', $loan));
    $response->assertRedirect();

    $loan->refresh();
    expect($loan->status)->toBe('approved');
    expect($loan->approved_at)->not->toBeNull();
});

test('admin can reject a pending loan', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $loan = Loan::factory()->create(['status' => 'pending']);

    $response = $this->patch(route('admin.loans.reject', $loan));
    $response->assertRedirect();

    $loan->refresh();
    expect($loan->status)->toBe('rejected');
});
