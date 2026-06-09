<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Customers -->
        <flux:card class="flex flex-col justify-between">
            <div>
                <flux:heading size="lg">Customers</flux:heading>
                <flux:text class="mt-2 text-xs text-slate-400">Total registered users.</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-zinc-950 dark:text-white">
                    {{ $stats['total_customers'] }}
                </span>
            </div>
        </flux:card>

        <!-- Total Loans -->
        <flux:card class="flex flex-col justify-between">
            <div>
                <flux:heading size="lg">Total Loans</flux:heading>
                <flux:text class="mt-2 text-xs text-slate-400">Total applications.</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-zinc-950 dark:text-white">
                    {{ $stats['total_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Pending -->
        <flux:card class="flex flex-col justify-between border-amber-200 dark:border-amber-900/50 bg-amber-50/10">
            <div>
                <flux:heading size="lg" class="text-amber-800 dark:text-amber-300">Pending</flux:heading>
                <flux:text class="mt-2 text-xs text-amber-700/80 dark:text-amber-400/80">Awaiting approval.</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-amber-700 dark:text-amber-400">
                    {{ $stats['pending_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Approved -->
        <flux:card class="flex flex-col justify-between border-green-200 dark:border-green-900/50 bg-green-50/10">
            <div>
                <flux:heading size="lg" class="text-green-800 dark:text-green-300">Approved</flux:heading>
                <flux:text class="mt-2 text-xs text-green-700/80 dark:text-green-400/80">Active agreements.</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-green-700 dark:text-green-400">
                    {{ $stats['approved_loans'] }}
                </span>
            </div>
        </flux:card>

        <!-- Completed -->
        <flux:card class="flex flex-col justify-between border-blue-200 dark:border-blue-900/50 bg-blue-50/10">
            <div>
                <flux:heading size="lg" class="text-blue-800 dark:text-blue-300">Completed</flux:heading>
                <flux:text class="mt-2 text-xs text-blue-700/80 dark:text-blue-400/80">Fully settled loans.</flux:text>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-blue-700 dark:text-blue-400">
                    {{ $stats['completed_loans'] }}
                </span>
            </div>
        </flux:card>
    </div>

    <!-- Financial Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Borrowed Amount</span>
            <div class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                ₹{{ number_format($stats['total_borrowed'], 2) }}
            </div>
        </flux:card>

        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Repaid Amount</span>
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                ₹{{ number_format($stats['total_repaid'], 2) }}
            </div>
        </flux:card>

        <flux:card class="space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Outstanding Amount</span>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-500">
                ₹{{ number_format($stats['total_outstanding'], 2) }}
            </div>
        </flux:card>
    </div>
</div>
