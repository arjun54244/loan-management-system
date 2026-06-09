<?php

namespace App\Livewire\Admin\Loans;

use App\Models\Loan;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url]
    public $status = '';

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $loans = Loan::with('user')
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.loans.index', compact('loans'));
    }
}
