<div class="max-w-3xl mx-auto space-y-8">
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                Loan Account #{{ $loan->id }}
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Submit a new payment installment or review your transaction timeline below.
            </p>
        </div>
        <div>
            @if(strtolower($loan->status) === 'approved')
                <flux:badge color="green">{{ ucfirst($loan->status) }}</flux:badge>
            @elseif(strtolower($loan->status) === 'pending')
                <flux:badge color="amber">{{ ucfirst($loan->status) }}</flux:badge>
            @else
                <flux:badge color="red">{{ ucfirst($loan->status) }}</flux:badge>
            @endif
        </div>
    </div>

    @if(strtolower($loan->status) === 'approved')
        <flux:card>
            <div class="flex flex-col space-y-1.5 mb-4">
                <flux:heading size="lg">{{ __('Make a Repayment') }}</flux:heading>
            </div>

            <form wire:submit="recordRepayment" class="flex flex-col sm:flex-row gap-4 items-end sm:items-center">
                <div class="w-full sm:max-w-xs">
                    <flux:input 
                        wire:model="amount" 
                        label="Payment Amount (₹)" 
                        type="number" 
                        step="0.01" 
                        placeholder="0.00" 
                        required 
                    />
                </div>

                <flux:button 
                    type="submit" 
                    variant="primary" 
                    class="w-full sm:w-auto mt-4 sm:mt-5"
                >
                    Submit Payment
                </flux:button>
            </form>
        </flux:card>
    @endif

    <div class="space-y-3">
        <flux:heading size="md" class="pl-1">{{ __('Repayment History') }}</flux:heading>

        <flux:card class="p-0 overflow-hidden">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Payment Date</flux:table.column>
                    <flux:table.column class="text-right">Amount Paid</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @forelse($this->repayments as $repayment)
                        <flux:table.row>
                            <flux:table.cell>{{ \Carbon\Carbon::parse($repayment->payment_date)->format('M d, Y') }}</flux:table.cell>
                            <flux:table.cell class="text-right font-medium">₹{{ number_format($repayment->amount, 2) }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="2" class="text-center py-8 text-slate-400 dark:text-slate-500 italic">
                                {{ __('No repayments made yet.') }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </flux:card>
    </div>
</div>
