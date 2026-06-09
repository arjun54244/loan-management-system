<?php

declare(strict_types=1);

namespace App\Livewire\Customer;

use App\Models\Loan;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MyLoans extends Component
{
    /**
     * Fetch the loans for the currently authenticated customer.
     */
    #[Computed]
    public function loans()
    {
        return Loan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.customer.my-loans');
    }
}
