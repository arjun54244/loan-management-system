<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'loan_id' => $this->id,
            'loan_amount' => (float) $this->loan_amount,
            'total_repaid' => (float) $this->total_repaid,
            'outstanding_balance' => (float) $this->outstanding_balance,
            'repayment_percentage' => (float) $this->repayment_percentage,
            'status' => $this->status,
        ];
    }
}
