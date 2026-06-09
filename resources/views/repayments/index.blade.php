@extends('layouts.frontend')
@section('content')
    <div class="max-w-5xl mx-auto">
        <livewire:customer.repayments-list :loan="$loan" />
    </div>
@endsection