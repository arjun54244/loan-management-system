<div class="space-y-4">

    @if(session('success'))
        <div class="rounded-md bg-emerald-50 p-4 border border-emerald-200 dark:bg-emerald-950/50 dark:border-emerald-900 mb-4">
            <div class="flex">
                <div class="ml-3">
                    <p class="text-sm font-medium text-emerald-800 dark:text-emerald-400">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <div class="flex space-x-2">
            <flux:button wire:click="$set('status', '')" size="sm" variant="{{ $status === '' ? 'primary' : 'ghost' }}">All</flux:button>
            <flux:button wire:click="$set('status', 'pending')" size="sm" variant="{{ $status === 'pending' ? 'primary' : 'ghost' }}">Pending</flux:button>
            <flux:button wire:click="$set('status', 'approved')" size="sm" variant="{{ $status === 'approved' ? 'primary' : 'ghost' }}">Approved</flux:button>
            <flux:button wire:click="$set('status', 'rejected')" size="sm" variant="{{ $status === 'rejected' ? 'primary' : 'ghost' }}">Rejected</flux:button>
        </div>
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Loan ID</flux:table.column>
                <flux:table.column>Customer Name</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Loan Amount</flux:table.column>
                <flux:table.column>Repaid Amount</flux:table.column>
                <flux:table.column>Outstanding Balance</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Created Date</flux:table.column>
                <flux:table.column class="text-right">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($loans as $loan)
                    <flux:table.row>
                        <flux:table.cell>#{{ $loan->id }}</flux:table.cell>
                        <flux:table.cell>
                            <a href="{{ route('admin.customers.show', $loan->user) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold" wire:navigate>
                                {{ $loan->user->name }}
                            </a>
                        </flux:table.cell>
                        <flux:table.cell>{{ $loan->user->email }}</flux:table.cell>
                        <flux:table.cell>₹{{ number_format($loan->loan_amount, 2) }}</flux:table.cell>
                        <flux:table.cell class="text-green-600 dark:text-green-400">₹{{ number_format($loan->total_repaid, 2) }}</flux:table.cell>
                        <flux:table.cell class="text-amber-600 dark:text-amber-500">₹{{ number_format($loan->outstanding_balance, 2) }}</flux:table.cell>
                        <flux:table.cell>
                            @if($loan->status === 'approved')
                                <flux:badge color="emerald" size="sm">Approved</flux:badge>
                            @elseif($loan->status === 'pending')
                                <flux:badge color="amber" size="sm">Pending</flux:badge>
                            @elseif($loan->status === 'completed')
                                <flux:badge color="blue" size="sm">Completed</flux:badge>
                            @else
                                <flux:badge color="red" size="sm">Rejected</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $loan->created_at->format('M d, Y') }}</flux:table.cell>
                        <flux:table.cell class="text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <flux:button href="{{ route('admin.loans.show', $loan) }}" size="sm" variant="ghost" wire:navigate>View</flux:button>
                                
                                @if($loan->status === 'pending')
                                    <form method="POST" action="{{ route('admin.loans.approve', $loan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" size="sm" variant="primary">Approve</flux:button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.loans.reject', $loan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <flux:button type="submit" size="sm" variant="danger">Reject</flux:button>
                                    </form>
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="9" class="text-center text-slate-500">
                            No loans found.
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $loans->links() }}
        </div>
    </flux:card>

</div>
