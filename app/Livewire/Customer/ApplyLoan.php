<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Loan;
use Flux\Flux;
use Livewire\Component;

class ApplyLoan extends Component
{
    public ?float $loan_amount = null;

    public ?int $tenure_months = null;

    public string $purpose = '';

    /**
     * Get the validation rules.
     *
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'loan_amount' => ['required', 'numeric', 'min:1000'],
            'tenure_months' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * Submit a new loan request.
     */
    public function save()
    {
        $validated = $this->validate();

        Loan::create([
            'user_id' => auth()->id(),
            'loan_amount' => $validated['loan_amount'],
            'tenure_months' => $validated['tenure_months'],
            'purpose' => $validated['purpose'],
            'status' => 'pending',
        ]);

        Flux::toast(variant: 'success', text: __('Loan application submitted successfully.'));

        return $this->redirect(route('loans.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.customer.apply-loan');
    }
}
