<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Loan;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RepaymentsList extends Component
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
     * Load the repayments list for the loan.
     */
    #[Computed]
    public function repayments()
    {
        return $this->loan->repayments()
            ->latest()
            ->get();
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

        $validated = $this->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $this->loan->repayments()->create([
            'amount' => $validated['amount'],
            'payment_date' => now()->toDateString(),
        ]);

        $this->amount = null;

        Flux::toast(variant: 'success', text: __('Payment recorded successfully.'));
    }

    public function render()
    {
        return view('livewire.customer.repayments-list');
    }
}
