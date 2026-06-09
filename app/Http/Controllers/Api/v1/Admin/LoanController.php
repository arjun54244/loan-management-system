<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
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
        $status = $request->query('status');

        $loans = Loan::with('user')
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();

        return $this->jsonResponse(
            LoanResource::collection($loans),
            'All loans retrieved successfully'
        );
    }

    public function approve(Loan $loan): JsonResponse
    {
        $this->authorize('updateStatus', $loan);

        if ($loan->status !== 'pending') {
            return $this->jsonError('Only pending loans can be approved.', 400);
        }

        $loan->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return $this->jsonResponse(
            new LoanResource($loan->load('user')),
            'Loan approved successfully'
        );
    }

    public function reject(Loan $loan): JsonResponse
    {
        $this->authorize('updateStatus', $loan);

        if ($loan->status !== 'pending') {
            return $this->jsonError('Only pending loans can be rejected.', 400);
        }

        $loan->update([
            'status' => 'rejected',
        ]);

        return $this->jsonResponse(
            new LoanResource($loan->load('user')),
            'Loan rejected successfully'
        );
    }
}
