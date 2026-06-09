<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRepaymentRequest;
use App\Http\Resources\RepaymentResource;
use App\Models\Loan;
use App\Models\Repayment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RepaymentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request, Loan $loan): JsonResponse
    {
        $this->authorize('viewAny', [Repayment::class, $loan]);

        $repayments = $loan->repayments()->latest()->get();

        return $this->jsonResponse(
            RepaymentResource::collection($repayments),
            'Repayments retrieved successfully'
        );
    }

    public function store(StoreRepaymentRequest $request, Loan $loan): JsonResponse
    {
        // Explicit check for loan status if policy doesn't handle or to return a specific 400 Bad Request
        if ($loan->status !== 'approved') {
            return $this->jsonError('Repayments can only be submitted for approved loans.', 400);
        }

        $this->authorize('create', [Repayment::class, $loan]);

        $validated = $request->validated();

        $repayment = $loan->repayments()->create([
            'amount' => $validated['amount'],
            'payment_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully',
            'loan_balance' => (float) $loan->outstanding_balance,
            'total_repaid' => (float) $loan->total_repaid,
        ], 201);
    }
}
