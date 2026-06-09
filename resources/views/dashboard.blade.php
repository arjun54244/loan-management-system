<x-layouts::app title="Admin Dashboard">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
                Admin Dashboard
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Overview of the system's loan applications and totals.
            </p>
        </div>

        <livewire:admin.dashboard />

    </div>
</x-layouts::app>
