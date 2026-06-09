<x-layouts::app title="Repayment Tracking">
    <div class="space-y-6">

        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                Repayment Tracking
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Overview of all repayments across the system.
            </p>
        </div>

        <livewire:admin.repayments.index />

    </div>
</x-layouts::app>
