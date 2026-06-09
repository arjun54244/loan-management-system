<x-layouts::app title="Customer Profile - {{ $user->name }}">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                    Customer Profile
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Detailed registration, application history, and credit profile.
                </p>
            </div>
            <div>
                <flux:button href="{{ route('admin.loans.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                    Back to Loans
                </flux:button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Customer info card -->
            <flux:card class="space-y-4 lg:col-span-1">
                <div class="flex flex-col items-center text-center pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center text-2xl font-bold text-slate-800 dark:text-slate-200 mb-3">
                        {{ $user->initials() }}
                    </div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-50">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-400 dark:text-slate-500">{{ $user->email }}</p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400 dark:text-slate-500">Registered On</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 dark:text-slate-500">Total Applications</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $user->loan_stats['total_loans'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 dark:text-slate-500">Active Loans</span>
                        <span class="font-medium text-green-600 dark:text-green-400">{{ $user->loan_stats['active_loans'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 dark:text-slate-500">Completed Loans</span>
                        <span class="font-medium text-blue-600 dark:text-blue-400">{{ $user->loan_stats['completed_loans'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 dark:text-slate-500">Rejected Applications</span>
                        <span class="font-medium text-red-600 dark:text-red-400">{{ $user->loan_stats['rejected_loans'] }}</span>
                    </div>
                </div>
            </flux:card>

            <!-- Loan stats and details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Loan Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Borrowed</span>
                        <div class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                            ₹{{ number_format($user->loan_stats['total_borrowed'], 2) }}
                        </div>
                    </flux:card>

                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Repaid</span>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            ₹{{ number_format($user->loan_stats['total_repaid'], 2) }}
                        </div>
                    </flux:card>

                    <flux:card class="space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Outstanding Balance</span>
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-500">
                            ₹{{ number_format($user->loan_stats['total_outstanding'], 2) }}
                        </div>
                    </flux:card>
                </div>

                <!-- Customer Loan List -->
                <div class="space-y-3">
                    <flux:heading size="lg">{{ __('Application History') }}</flux:heading>

                    <flux:card class="p-0 overflow-hidden">
                        <flux:table>
                            <flux:table.columns>
                                <flux:table.column>ID</flux:table.column>
                                <flux:table.column>Loan Amount</flux:table.column>
                                <flux:table.column>Outstanding</flux:table.column>
                                <flux:table.column>Status</flux:table.column>
                                <flux:table.column>Created Date</flux:table.column>
                                <flux:table.column class="text-right">Action</flux:table.column>
                            </flux:table.columns>

                            <flux:table.rows>
                                @forelse($user->loans as $loan)
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">#{{ $loan->id }}</flux:table.cell>
                                        <flux:table.cell>₹{{ number_format($loan->loan_amount, 2) }}</flux:table.cell>
                                        <flux:table.cell>₹{{ number_format($loan->outstanding_balance, 2) }}</flux:table.cell>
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
                                            <flux:button href="{{ route('admin.loans.show', $loan) }}" size="sm" variant="ghost" icon="arrow-right" wire:navigate>
                                                View Loan
                                            </flux:button>
                                        </flux:table.cell>
                                    </flux:table.row>
                                @empty
                                    <flux:table.row>
                                        <flux:table.cell colspan="6" class="text-center py-8 text-slate-400 dark:text-slate-500 italic">
                                            {{ __('No applications found.') }}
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
