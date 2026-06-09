<?php

namespace App\Livewire\Admin;

use App\Models\Loan;
use App\Models\Repayment;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $loans = Loan::all();

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_loans' => $loans->count(),
            'pending_loans' => $loans->where('status', 'pending')->count(),
            'approved_loans' => $loans->where('status', 'approved')->count(),
            'completed_loans' => $loans->where('status', 'completed')->count(),
            'total_borrowed' => (float) $loans->whereIn('status', ['approved', 'completed'])->sum('loan_amount'),
            'total_repaid' => (float) $loans->sum('total_repaid_amount'),
            'total_outstanding' => (float) $loans->where('status', 'approved')->sum('outstanding_balance'),
        ];

        return view('livewire.admin.dashboard', compact('stats'));
    }
}
