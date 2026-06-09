<flux:card>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Repayment ID</flux:table.column>
            <flux:table.column>Loan ID</flux:table.column>
            <flux:table.column>Customer Name</flux:table.column>
            <flux:table.column>Amount</flux:table.column>
            <flux:table.column>Payment Date</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($repayments as $repayment)
                <flux:table.row>
                    <flux:table.cell>#{{ $repayment->id }}</flux:table.cell>
                    <flux:table.cell>
                        <a href="{{ route('admin.loans.show', $repayment->loan) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold" wire:navigate>
                            #{{ $repayment->loan_id }}
                        </a>
                    </flux:table.cell>
                    <flux:table.cell>
                        @if($repayment->loan && $repayment->loan->user)
                            <a href="{{ route('admin.customers.show', $repayment->loan->user) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold" wire:navigate>
                                {{ $repayment->loan->user->name }}
                            </a>
                        @else
                            N/A
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>₹{{ number_format($repayment->amount, 2) }}</flux:table.cell>
                    <flux:table.cell>{{ \Carbon\Carbon::parse($repayment->payment_date)->format('M d, Y') }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-slate-500">
                        No repayments found.
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">
        {{ $repayments->links() }}
    </div>
</flux:card>
