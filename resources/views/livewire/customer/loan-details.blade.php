<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                Loan Account #{{ $loan->id }}
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Detailed view of your loan performance, balances, and payment timeline.
            </p>
        </div>
        <div>
            @if(strtolower($loan->status) === 'approved')
                <flux:badge color="green">{{ ucfirst($loan->status) }}</flux:badge>
            @elseif(strtolower($loan->status) === 'pending')
                <flux:badge color="amber">{{ ucfirst($loan->status) }}</flux:badge>
            @elseif(strtolower($loan->status) === 'completed')
                <flux:badge color="blue">{{ ucfirst($loan->status) }}</flux:badge>
            @else
                <flux:badge color="red">{{ ucfirst($loan->status) }}</flux:badge>
            @endif
        </div>
    </div>

    <!-- Stats & Progress Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Principal Amount</span>
            <div class="text-2xl font-bold text-slate-800 dark:text-slate-100">₹{{ number_format($loan->loan_amount, 2) }}</div>
        </flux:card>

        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Repaid</span>
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">₹{{ number_format($loan->total_repaid, 2) }}</div>
        </flux:card>

        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Outstanding Balance</span>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-500">₹{{ number_format($loan->outstanding_balance, 2) }}</div>
        </flux:card>
    </div>

    <!-- Progress Bar Card -->
    <flux:card class="space-y-4">
        <div class="flex items-center justify-between">
            <flux:heading size="md">{{ __('Repayment Progress') }}</flux:heading>
            <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ $loan->repayment_percentage }}%</span>
        </div>
        <div class="w-full bg-slate-200 dark:bg-slate-700 h-2.5 rounded-full overflow-hidden">
            <div class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: {{ $loan->repayment_percentage }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-slate-400 dark:text-slate-500">
            <span>Remaining Amount to Pay: ₹{{ number_format($loan->remaining_amount, 2) }}</span>
            <span>Tenure: {{ $loan->tenure_months }} Months</span>
        </div>
    </flux:card>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Loan Information -->
        <flux:card class="lg:col-span-1 space-y-4">
            <flux:heading size="lg">{{ __('Loan Details') }}</flux:heading>
            
            <div class="space-y-3 divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                <div class="pt-2 flex justify-between">
                    <span class="text-slate-400 dark:text-slate-500">Loan ID</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">#{{ $loan->id }}</span>
                </div>
                <div class="pt-2 flex justify-between">
                    <span class="text-slate-400 dark:text-slate-500">Application Date</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $loan->created_at->format('M d, Y') }}</span>
                </div>
                <div class="pt-2 flex justify-between">
                    <span class="text-slate-400 dark:text-slate-500">Approved Date</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">
                        {{ $loan->approved_at ? $loan->approved_at->format('M d, Y') : 'N/A' }}
                    </span>
                </div>
                <div class="pt-2 flex justify-between">
                    <span class="text-slate-400 dark:text-slate-500">Completion Date</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">
                        {{ $loan->completed_at ? $loan->completed_at->format('M d, Y') : 'N/A' }}
                    </span>
                </div>
                <div class="pt-2 space-y-1">
                    <span class="text-slate-400 dark:text-slate-500 block">Purpose</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200 block text-xs bg-slate-50 dark:bg-slate-800 p-2 rounded">
                        {{ $loan->purpose }}
                    </span>
                </div>
            </div>
        </flux:card>

        <!-- Repayment Action & History -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Repayment form -->
            @if($loan->status === 'approved' && $loan->outstanding_balance > 0)
                <flux:card class="space-y-4">
                    <flux:heading size="lg">{{ __('Submit Repayment') }}</flux:heading>
                    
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
            @elseif($loan->status === 'completed' || $loan->outstanding_balance <= 0)
                <flux:card class="border border-green-200 bg-green-50 dark:bg-green-950/20 dark:border-green-900/50 p-6 flex flex-col items-center justify-center text-center space-y-2">
                    <div class="p-2 bg-green-100 dark:bg-green-900/40 rounded-full text-green-600 dark:text-green-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <flux:heading size="lg" class="text-green-800 dark:text-green-300 font-semibold">{{ __('Loan Fully Repaid') }}</flux:heading>
                    <p class="text-sm text-green-600 dark:text-green-400">This loan has been fully settled and closed.</p>
                </flux:card>
            @endif

            <!-- Repayment History -->
            <div class="space-y-3">
                <flux:heading size="md" class="pl-1">{{ __('Repayment History') }}</flux:heading>

                <flux:card class="p-0 overflow-hidden">
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Payment ID</flux:table.column>
                            <flux:table.column>Payment Date</flux:table.column>
                            <flux:table.column class="text-right">Amount Paid</flux:table.column>
                            <flux:table.column class="text-right">Running Balance</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @forelse($this->repayments as $repayment)
                                <flux:table.row>
                                    <flux:table.cell class="font-semibold text-xs text-slate-500">PAY-{{ $repayment->id }}</flux:table.cell>
                                    <flux:table.cell>{{ \Carbon\Carbon::parse($repayment->payment_date)->format('M d, Y') }}</flux:table.cell>
                                    <flux:table.cell class="text-right font-medium text-green-600 dark:text-green-400">₹{{ number_format($repayment->amount, 2) }}</flux:table.cell>
                                    <flux:table.cell class="text-right font-medium">₹{{ number_format($repayment->running_balance, 2) }}</flux:table.cell>
                                </flux:table.row>
                            @empty
                                <flux:table.row>
                                    <flux:table.cell colspan="4" class="text-center py-8 text-slate-400 dark:text-slate-500 italic">
                                        {{ __('No repayments made yet.') }}
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforelse
                        </flux:table.rows>
                    </flux:table>
                </flux:card>
            </div>
        </div>
    </div>
</div>
