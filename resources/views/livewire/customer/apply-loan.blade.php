<div class="max-w-md mx-auto my-12">
    <flux:card>
        <div class="flex flex-col space-y-1.5 mb-6">
            <h1 class="text-2xl font-semibold leading-none tracking-tight text-slate-900 dark:text-slate-50">
                Apply for Loan
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Submit your details below to request a new loan.
            </p>
        </div>

        <form wire:submit="save" class="space-y-6">
            <flux:input 
                wire:model="loan_amount" 
                label="Loan Amount (₹)" 
                type="number" 
                placeholder="e.g. 5000" 
                required 
            />

            <flux:input 
                wire:model="tenure_months" 
                label="Tenure (Months)" 
                type="number" 
                placeholder="e.g. 12" 
                required 
            />

            <flux:textarea 
                wire:model="purpose" 
                label="Purpose" 
                rows="4" 
                placeholder="Describe the purpose of your loan..." 
                required 
            />

            <flux:button 
                type="submit" 
                variant="primary"
                class="w-full"
            >
                Submit Application
            </flux:button>
        </form>
    </flux:card>
</div>
