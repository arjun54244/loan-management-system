<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Loan;
use App\Models\Repayment;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Component;

class LoanDetails extends Component
{
    public Loan $loan;

    public ?float $amount = null;

    /**
     * Mount the component and authorize the customer.
     */
    public function mount(Loan $loan): void
    {
        abort_if(
            $loan->user_id !== auth()->id(),
            403
        );

        $this->loan = $loan;
    }

    /**
     * Load the repayments list for the loan with running balance.
     */
    #[Computed]
    public function repayments()
    {
        $runningBalance = (float) $this->loan->loan_amount;

        // Fetch oldest first to compute running balance in sequence
        $repayments = $this->loan->repayments()
            ->oldest()
            ->get();

        foreach ($repayments as $repayment) {
            $runningBalance -= (float) $repayment->amount;
            $repayment->running_balance = max(0.0, $runningBalance);
        }

        // Return latest first for display
        return $repayments->reverse();
    }

    /**
     * Record a new repayment.
     */
    public function recordRepayment(): void
    {
        abort_if(
            $this->loan->user_id !== auth()->id(),
            403
        );

        abort_if(
            $this->loan->status !== 'approved',
            400,
            'Repayments can only be made for approved loans.'
        );

        $remaining = (float) $this->loan->outstanding_balance;

        $validated = $this->validate([
            'amount' => [
                'required',
                'numeric',
                'min:1',
                function ($attribute, $value, $fail) use ($remaining) {
                    if ($value > $remaining) {
                        $fail('Payment amount exceeds remaining loan balance.');
                    }
                }
            ],
        ]);

        $this->loan->repayments()->create([
            'amount' => $validated['amount'],
            'payment_date' => now()->toDateString(),
        ]);

        $this->amount = null;
        $this->loan->refresh();

        Flux::toast(variant: 'success', text: __('Payment recorded successfully.'));
    }

    public function render()
    {
        return view('livewire.customer.loan-details');
    }
}
