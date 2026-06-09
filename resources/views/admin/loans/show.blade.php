<x-layouts::app title="Loan Lifecycle - #{{ $loan->id }}">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                    Loan Lifecycle #{{ $loan->id }}
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Full overview, lifecycle timeline, audit logs, and performance metrics.
                </p>
            </div>
            <div class="flex items-center gap-3">
                @if(strtolower($loan->status) === 'pending')
                    <form action="{{ route('admin.loans.approve', $loan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <flux:button type="submit" variant="primary" size="sm">
                            Approve Loan
                        </flux:button>
                    </form>
                    <form action="{{ route('admin.loans.reject', $loan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <flux:button type="submit" variant="danger" size="sm">
                            Reject Loan
                        </flux:button>
                    </form>
                @endif
                <flux:button href="{{ route('admin.loans.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                    Back to Loans
                </flux:button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Panel: Customer and Loan Info -->
            <div class="space-y-6 lg:col-span-1">
                <!-- Customer info card -->
                <flux:card class="space-y-4">
                    <flux:heading size="lg">{{ __('Customer Details') }}</flux:heading>
                    
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center font-bold text-slate-800 dark:text-slate-200">
                            {{ $loan->user->initials() }}
                        </div>
                        <div>
                            <a href="{{ route('admin.customers.show', $loan->user) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 block" wire:navigate>
                                {{ $loan->user->name }}
                            </a>
                            <span class="text-xs text-slate-400 dark:text-slate-500 block">{{ $loan->user->email }}</span>
                        </div>
                    </div>
                </flux:card>

                <!-- Loan details card -->
                <flux:card class="space-y-4">
                    <flux:heading size="lg">{{ __('Loan Details') }}</flux:heading>

                    <div class="space-y-3 divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                        <div class="pt-2 flex justify-between">
                            <span class="text-slate-400 dark:text-slate-500">Loan ID</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">#{{ $loan->id }}</span>
                        </div>
                        <div class="pt-2 flex justify-between">
                            <span class="text-slate-400 dark:text-slate-500">Loan Status</span>
                            <span>
                                @if(strtolower($loan->status) === 'approved')
                                    <flux:badge color="green" size="sm">{{ ucfirst($loan->status) }}</flux:badge>
                                @elseif(strtolower($loan->status) === 'pending')
                                    <flux:badge color="amber" size="sm">{{ ucfirst($loan->status) }}</flux:badge>
                                @elseif(strtolower($loan->status) === 'completed')
                                    <flux:badge color="blue" size="sm">{{ ucfirst($loan->status) }}</flux:badge>
                                @else
                                    <flux:badge color="red" size="sm">{{ ucfirst($loan->status) }}</flux:badge>
                                @endif
                            </span>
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
                        <div class="pt-2 flex justify-between">
                            <span class="text-slate-400 dark:text-slate-500">Tenure</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">{{ $loan->tenure_months }} Months</span>
                        </div>
                        <div class="pt-2 space-y-1">
                            <span class="text-slate-400 dark:text-slate-500 block">Purpose</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200 block text-xs bg-slate-50 dark:bg-slate-800 p-2 rounded">
                                {{ $loan->purpose }}
                            </span>
                        </div>
                    </div>
                </flux:card>
            </div>

            <!-- Right Panel: Financial Metrics and Repayments -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Financial details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Principal Amount</span>
                        <div class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                            ₹{{ number_format($loan->loan_amount, 2) }}
                        </div>
                    </flux:card>

                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Repaid</span>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            ₹{{ number_format($loan->total_repaid, 2) }}
                        </div>
                    </flux:card>

                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Outstanding Balance</span>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-500">
                            ₹{{ number_format($loan->outstanding_balance, 2) }}
                        </div>
                    </flux:card>
                </div>

                <!-- Repayment Summary Card -->
                <flux:card class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 block font-medium">Number of Payments</span>
                        <span class="text-lg font-bold text-slate-800 dark:text-slate-200">{{ $loan->repayments->count() }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 block font-medium">Last Payment Date</span>
                        <span class="text-lg font-bold text-slate-800 dark:text-slate-200">
                            {{ $lastPaymentDate ? \Carbon\Carbon::parse($lastPaymentDate)->format('M d, Y') : 'N/A' }}
                        </span>
                    </div>
                </flux:card>

                <!-- Repayment History Table -->
                <div class="space-y-3">
                    <flux:heading size="lg">{{ __('Repayment History (Read-only)') }}</flux:heading>

                    <flux:card class="p-0 overflow-hidden">
                        <flux:table>
                            <flux:table.columns>
                                <flux:table.column>Payment ID</flux:table.column>
                                <flux:table.column>Payment Date</flux:table.column>
                                <flux:table.column class="text-right">Amount Paid</flux:table.column>
                                <flux:table.column class="text-right">Running Balance After Payment</flux:table.column>
                            </flux:table.columns>

                            <flux:table.rows>
                                @forelse($repayments as $repayment)
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold text-xs text-slate-500">PAY-{{ $repayment->id }}</flux:table.cell>
                                        <flux:table.cell>{{ \Carbon\Carbon::parse($repayment->payment_date)->format('M d, Y') }}</flux:table.cell>
                                        <flux:table.cell class="text-right font-medium text-green-600 dark:text-green-400">₹{{ number_format($repayment->amount, 2) }}</flux:table.cell>
                                        <flux:table.cell class="text-right font-medium">₹{{ number_format($repayment->running_balance, 2) }}</flux:table.cell>
                                    </flux:table.row>
                                @empty
                                    <flux:table.row>
                                        <flux:table.cell colspan="4" class="text-center py-8 text-slate-400 dark:text-slate-500 italic">
                                            {{ __('No repayments recorded.') }}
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
</x-layouts::app>
