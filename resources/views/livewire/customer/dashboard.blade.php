<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Loans Card -->
        <flux:card class="flex flex-col justify-between">
            <div>
                <flux:heading size="lg">{{ __('Total Loans') }}</flux:heading>
                <flux:text class="mt-2 text-xs text-slate-400">{{ __('Submitted applications.') }}</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-zinc-950 dark:text-white">
                    {{ $this->stats['total_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Approved Loans Card -->
        <flux:card class="flex flex-col justify-between border-green-200 dark:border-green-900/50 bg-green-50/10">
            <div>
                <flux:heading size="lg" class="text-green-800 dark:text-green-300">{{ __('Approved Loans') }}</flux:heading>
                <flux:text class="mt-2 text-xs text-green-700/80 dark:text-green-400/80">{{ __('Active loan agreements.') }}</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-green-700 dark:text-green-400">
                    {{ $this->stats['approved_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Pending Loans Card -->
        <flux:card class="flex flex-col justify-between border-amber-200 dark:border-amber-900/50 bg-amber-50/10">
            <div>
                <flux:heading size="lg" class="text-amber-800 dark:text-amber-300">{{ __('Pending Loans') }}</flux:heading>
                <flux:text class="mt-2 text-xs text-amber-700/80 dark:text-amber-400/80">{{ __('Currently under review.') }}</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-amber-700 dark:text-amber-400">
                    {{ $this->stats['pending_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Completed Loans Card -->
        <flux:card class="flex flex-col justify-between border-blue-200 dark:border-blue-900/50 bg-blue-50/10">
            <div>
                <flux:heading size="lg" class="text-blue-800 dark:text-blue-300">{{ __('Completed Loans') }}</flux:heading>
                <flux:text class="mt-2 text-xs text-blue-700/80 dark:text-blue-400/80">{{ __('Fully settled loans.') }}</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-blue-700 dark:text-blue-400">
                    {{ $this->stats['completed_loans'] }}
                </span>
            </div>
        </flux:card>
    </div>

    <!-- Financial Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Borrowed -->
        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Borrowed</span>
            <div class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                ₹{{ number_format($this->stats['total_borrowed'], 2) }}
            </div>
        </flux:card>

        <!-- Total Repaid -->
        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Repaid</span>
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                ₹{{ number_format($this->stats['total_repaid'], 2) }}
            </div>
        </flux:card>

        <!-- Outstanding Balance -->
        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Outstanding Balance</span>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-500">
                ₹{{ number_format($this->stats['outstanding_balance'], 2) }}
            </div>
        </flux:card>
    </div>
</div>
