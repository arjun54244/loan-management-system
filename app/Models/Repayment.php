<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'loan_id',
    'amount',
    'payment_date',
])]
class Repayment extends Model
{
    use HasFactory;
   public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    protected static function booted(): void
    {
        static::saved(function (Repayment $repayment) {
            $repayment->loan->updateBalance();
        });

        static::deleted(function (Repayment $repayment) {
            $repayment->loan->updateBalance();
        });
    }

    protected function casts(): array
    {
        return [
            'payment_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
