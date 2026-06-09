<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Loan;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Compute statistics for the authenticated customer.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function stats(): array
    {
        $userId = auth()->id();
        $loans = Loan::where('user_id', $userId)->get();

        return [
            'total_loans' => $loans->count(),

            'approved_loans' => $loans->where('status', 'approved')->count(),

            'pending_loans' => $loans->where('status', 'pending')->count(),

            'completed_loans' => $loans->where('status', 'completed')->count(),

            'total_borrowed' => (float) $loans->whereIn('status', ['approved', 'completed'])->sum('loan_amount'),

            'total_repaid' => (float) $loans->sum('total_repaid_amount'),

            'outstanding_balance' => (float) $loans->where('status', 'approved')->sum('outstanding_balance'),
        ];
    }

    public function render()
    {
        return view('livewire.customer.dashboard');
    }
}
