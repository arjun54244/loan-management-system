<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'loan_amount',
    'tenure_months',
    'purpose',
    'status',
    'approved_at',
    'total_repaid_amount',
    'outstanding_balance',
    'completed_at',
])]
class Loan extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Loan $loan) {
            $loan->total_repaid_amount = 0;
            $loan->outstanding_balance = $loan->loan_amount;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function repayments()
    {
        return $this->hasMany(Repayment::class);
    }

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'total_repaid_amount' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }
    /**
     * Compute total repaid amount from repayments.
     */
    public function getTotalRepaidAttribute(): float
    {
        return (float) $this->repayments()->sum('amount');
    }

    /**
     * Compute outstanding balance.
     */
    public function getOutstandingBalanceAttribute(): float
    {
        return (float) $this->loan_amount - $this->total_repaid;
    }

    /**
     * Determine if loan is completed.
     */
    public function getIsCompletedAttribute(): bool
    {
        return $this->outstanding_balance <= 0;
    }

    /**
     * Compute repayment percentage.
     */
    public function getRepaymentPercentageAttribute(): float
    {
        if ($this->loan_amount <= 0) {
            return 0.0;
        }
        return round(($this->total_repaid / $this->loan_amount) * 100, 2);
    }

    /**
     * Compute remaining amount to pay.
     */
    public function getRemainingAmountAttribute(): float
    {
        return max(0.0, (float) $this->outstanding_balance);
    }

    /**
     * Recalculate and persist balance fields.
     */
    public function updateBalance(): void
    {
        $totalRepaid = $this->repayments()->sum('amount');
        $this->total_repaid_amount = $totalRepaid;
        $this->outstanding_balance = $this->loan_amount - $totalRepaid;
        if ($this->outstanding_balance <= 0 && $this->status === 'approved') {
            $this->status = 'completed';
            $this->completed_at = now();
        }
        $this->save();
    }
}
