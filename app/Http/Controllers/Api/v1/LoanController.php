<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Resources\LoanResource;
use App\Models\Loan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        $loans = Loan::where('user_id', $request->user()->id)->latest()->get();
        
        return response()->json(LoanResource::collection($loans));
    }

    public function store(StoreLoanRequest $request): JsonResponse
    {
        $this->authorize('create', Loan::class);

        $validated = $request->validated();

        $loan = Loan::create([
            'user_id' => $request->user()->id,
            'loan_amount' => $validated['loan_amount'],
            'tenure_months' => $validated['tenure_months'],
            'purpose' => $validated['purpose'],
            'status' => 'pending',
        ]);

        return response()->json(new LoanResource($loan), 201);
    }

    public function show(Loan $loan): JsonResponse
    {
        $this->authorize('view', $loan);

        return response()->json(new LoanResource($loan));
    }
}
