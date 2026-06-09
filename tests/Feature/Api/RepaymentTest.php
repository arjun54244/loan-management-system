<?php

use App\Models\Loan;
use App\Models\User;
use App\Models\Repayment;

test('customer can view repayment history of their own loan via API', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
    ]);
    Repayment::factory()->create([
        'loan_id' => $loan->id,
        'amount' => 500,
    ]);

    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson("/api/v1/loans/{$loan->id}/repayments");

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonFragment(['amount' => 500]);
});

test('customer cannot view repayment history of other customers loan via API', function () {
    $customer1 = User::factory()->create(['role' => 'customer']);
    $customer2 = User::factory()->create(['role' => 'customer']);
    $loan2 = Loan::factory()->create([
        'user_id' => $customer2->id,
        'status' => 'approved',
    ]);

    $token = $customer1->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson("/api/v1/loans/{$loan2->id}/repayments");

    $response->assertStatus(403);
});

test('customer can submit a repayment for an approved loan via API', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $loan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'approved',
        'loan_amount' => 10000,
        'outstanding_balance' => 10000,
    ]);

    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson("/api/v1/loans/{$loan->id}/repayments", [
            'amount' => 2500,
        ]);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Payment recorded successfully',
            'loan_balance' => 7500,
            'total_repaid' => 2500,
        ]);

    $this->assertDatabaseHas('repayments', [
        'loan_id' => $loan->id,
        'amount' => 2500,
    ]);
});

test('customer cannot submit a repayment for pending or rejected loans via API', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $token = $user->createToken('test_token')->plainTextToken;

    // Pending Loan
    $pendingLoan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
    ]);
    $responsePending = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson("/api/v1/loans/{$pendingLoan->id}/repayments", ['amount' => 1000]);
    $responsePending->assertStatus(400);

    // Rejected Loan
    $rejectedLoan = Loan::factory()->create([
        'user_id' => $user->id,
        'status' => 'rejected',
    ]);
    $responseRejected = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson("/api/v1/loans/{$rejectedLoan->id}/repayments", ['amount' => 1000]);
    $responseRejected->assertStatus(400);
});
