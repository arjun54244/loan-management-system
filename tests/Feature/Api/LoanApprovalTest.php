<?php

use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Carbon;

test('admin can view all loan applications via API', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    Loan::factory()->create(['user_id' => $customer->id]);

    $token = $admin->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/admin/loans');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('customer cannot view administrative loans list via API', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $token = $customer->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/admin/loans');

    $response->assertStatus(403);
});

test('admin can approve a pending loan application via API', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $customer->id,
        'status' => 'pending',
    ]);

    $token = $admin->createToken('test_token')->plainTextToken;
    Carbon::setTestNow(now());

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->patchJson("/api/v1/admin/loans/{$loan->id}/approve");

    $response->assertStatus(200)
        ->assertJsonPath('data.status', 'approved');

    $loan->refresh();
    expect($loan->status)->toBe('approved');
    expect($loan->approved_at)->not->toBeNull();
});

test('admin can reject a pending loan application via API', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $customer->id,
        'status' => 'pending',
    ]);

    $token = $admin->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->patchJson("/api/v1/admin/loans/{$loan->id}/reject");

    $response->assertStatus(200)
        ->assertJsonPath('data.status', 'rejected');

    $loan->refresh();
    expect($loan->status)->toBe('rejected');
});

test('customer cannot approve or reject a loan application via API', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $customer->id,
        'status' => 'pending',
    ]);

    $token = $customer->createToken('test_token')->plainTextToken;

    $responseApprove = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->patchJson("/api/v1/admin/loans/{$loan->id}/approve");
    $responseApprove->assertStatus(403);

    $responseReject = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->patchJson("/api/v1/admin/loans/{$loan->id}/reject");
    $responseReject->assertStatus(403);
});
