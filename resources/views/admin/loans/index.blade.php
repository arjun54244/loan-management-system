<x-layouts::app title="Loan Applications">
    <div class="space-y-6">

        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                Loan Applications
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Review, approve, or decline pending customer loan requests.
            </p>
        </div>

        <livewire:admin.loans.index />

    </div>
</x-layouts::app>