<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                My Loans
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Manage and track your active or past loan applications.
            </p>
        </div>

        <a href="{{ route('loans.create') }}" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-950 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-slate-900 text-slate-50 hover:bg-slate-900/90 h-10 px-4 py-2 dark:bg-slate-50 dark:text-slate-900 dark:hover:bg-slate-50/90 shadow-sm" wire:navigate>
            Apply Loan
        </a>
    </div>

    <flux:card class="p-0 overflow-hidden">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>Loan Amount</flux:table.column>
                <flux:table.column>Total Repaid</flux:table.column>
                <flux:table.column>Outstanding Balance</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Created Date</flux:table.column>
                <flux:table.column class="text-right">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse($this->loans as $loan)
                    <flux:table.row>
                        <flux:table.cell class="font-semibold">#{{ $loan->id }}</flux:table.cell>
                        <flux:table.cell>₹{{ number_format($loan->loan_amount, 2) }}</flux:table.cell>
                        <flux:table.cell class="text-green-600 dark:text-green-400">₹{{ number_format($loan->total_repaid, 2) }}</flux:cell>
                        <flux:table.cell class="text-amber-600 dark:text-amber-500">₹{{ number_format($loan->outstanding_balance, 2) }}</flux:table.cell>
                        <flux:table.cell>
                            @if(strtolower($loan->status) === 'approved')
                                <flux:badge color="green" size="sm" inset="top bottom">{{ ucfirst($loan->status) }}</flux:badge>
                            @elseif(strtolower($loan->status) === 'pending')
                                <flux:badge color="amber" size="sm" inset="top bottom">{{ ucfirst($loan->status) }}</flux:badge>
                            @elseif(strtolower($loan->status) === 'completed')
                                <flux:badge color="blue" size="sm" inset="top bottom">{{ ucfirst($loan->status) }}</flux:badge>
                            @else
                                <flux:badge color="red" size="sm" inset="top bottom">{{ ucfirst($loan->status) }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $loan->created_at->format('M d, Y') }}</flux:table.cell>
                        <flux:table.cell class="text-right">
                            <flux:button href="{{ route('loans.show', $loan) }}" size="sm" variant="ghost" icon="arrow-right" wire:navigate>
                                View Details
                            </flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7" class="text-center py-8 text-slate-400 dark:text-slate-500 italic">
                            {{ __('No loans found.') }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
