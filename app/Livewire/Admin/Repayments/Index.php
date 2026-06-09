<?php

namespace App\Livewire\Admin\Repayments;

use App\Models\Repayment;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $repayments = Repayment::with(['loan.user'])->latest()->paginate(10);

        return view('livewire.admin.repayments.index', compact('repayments'));
    }
}
