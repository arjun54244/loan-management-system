<?php

use App\Models\Loan;
use App\Models\User;

test('authenticated customer can apply for a loan via API', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson('/api/v1/loans', [
            'loan_amount' => 5000,
            'tenure_months' => 12,
            'purpose' => 'Business expansion',
        ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'loan_id', 'loan_amount', 'total_repaid', 'outstanding_balance', 'repayment_percentage', 'status'
        ]);

    $this->assertDatabaseHas('loans', [
        'user_id' => $user->id,
        'loan_amount' => 5000,
        'status' => 'pending',
    ]);
});

test('loan application validation fails with invalid data via API', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson('/api/v1/loans', [
            'loan_amount' => 500, // min 1000
            'tenure_months' => 0,
            'purpose' => '',
        ]);

    $response->assertStatus(422);
});

test('customer can only retrieve their own loans list via API', function () {
    $customer1 = User::factory()->create(['role' => 'customer']);
    $customer2 = User::factory()->create(['role' => 'customer']);

    Loan::factory()->create(['user_id' => $customer1->id, 'loan_amount' => 2000]);
    Loan::factory()->create(['user_id' => $customer2->id, 'loan_amount' => 4000]);

    $token = $customer1->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/loans');

    $response->assertStatus(200)
        ->assertJsonCount(1)
        ->assertJsonFragment(['loan_amount' => 2000]);
});

test('customer can view their own loan details but not others via API', function () {
    $customer1 = User::factory()->create(['role' => 'customer']);
    $customer2 = User::factory()->create(['role' => 'customer']);

    $loan1 = Loan::factory()->create(['user_id' => $customer1->id]);
    $loan2 = Loan::factory()->create(['user_id' => $customer2->id]);

    $token = $customer1->createToken('test_token')->plainTextToken;

    // View own
    $responseOwn = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson("/api/v1/loans/{$loan1->id}");
    $responseOwn->assertStatus(200);

    // View other's
    $responseOther = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson("/api/v1/loans/{$loan2->id}");
    $responseOther->assertStatus(403);
});
