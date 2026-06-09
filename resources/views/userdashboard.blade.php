@section('title', 'Dashboard')

@extends('layouts.frontend')
@section('content')

<div class="max-w-5xl mx-auto space-y-6">
    <div class="space-y-1 mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
            Customer Dashboard
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Overview of your active loan applications and summaries.
        </p>
    </div>

    <livewire:customer.dashboard />
</div>

@endsection