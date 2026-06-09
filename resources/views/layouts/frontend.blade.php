<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-gray-100">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between">

            <a href="{{ route('dashboard') }}">
                Loan Management
            </a>

            <div class="flex gap-4">
                <a href="{{ route('loans.index') }}">
                    My Loans
                </a>
                @if(isset($loan) && $loan->exists)
                    <a href="{{ route('repayments.index', $loan) }}" class="text-blue-600">
                        Repayments
                    </a>
                @endif

                <a href="{{ route('loans.create') }}">
                    Apply Loan
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <main class="py-8 px-4">
        @yield('content')
    </main>

    @livewireScripts
</body>

</html>