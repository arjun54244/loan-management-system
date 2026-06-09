<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loan Management System - Fast & Secure Fintech Solutions</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-zinc-950 text-slate-950 dark:text-zinc-50 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="border-b border-slate-200 dark:border-zinc-800 bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="h-8 w-8 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                </svg>
                <span class="font-bold text-lg tracking-tight">Loan Management System</span>
            </div>
            
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm text-slate-600 dark:text-zinc-400">
                        Welcome, <span class="font-semibold text-slate-900 dark:text-zinc-50">{{ auth()->user()->name }}</span>
                    </span>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-500 dark:hover:bg-emerald-600 rounded-lg shadow transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium hover:text-emerald-600 dark:hover:text-emerald-500 transition">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-zinc-200 rounded-lg shadow transition">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative overflow-hidden bg-white dark:bg-zinc-900 py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col items-center text-center">
            <span class="px-3 py-1 text-xs font-semibold tracking-wider text-emerald-700 bg-emerald-100 dark:text-emerald-400 dark:bg-emerald-950/50 rounded-full mb-6">
                SECURE & FAST LOAN PROCESSING
            </span>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-slate-900 dark:text-white max-w-3xl leading-none">
                Smart Lending for Modern Borrowers
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-slate-500 dark:text-zinc-400 max-w-2xl leading-relaxed">
                Apply for personal or business loans online in minutes, track your applications in real-time, and make repayments effortlessly with our next-generation digital lending platform.
            </p>
            <div class="mt-10 flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-3 text-base font-semibold text-white bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-500 dark:hover:bg-emerald-600 rounded-lg shadow-lg transition">
                        Access Your Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 text-base font-semibold text-white bg-slate-900 hover:bg-slate-800 dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-zinc-200 rounded-lg shadow-lg transition">
                        Get Started Today
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-3 text-base font-semibold border border-slate-300 dark:border-zinc-700 rounded-lg shadow-sm hover:bg-slate-50 dark:hover:bg-zinc-800 transition">
                        Sign In
                    </a>
                @endauth
            </div>
        </div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-emerald-500/10 dark:bg-emerald-500/5 blur-3xl rounded-full -z-10"></div>
    </header>

    <!-- Features Section -->
    <section class="py-24 bg-slate-100/50 dark:bg-zinc-950/50 border-t border-b border-slate-200/60 dark:border-zinc-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Powerful Lending Features
                </h2>
                <p class="mt-4 text-slate-500 dark:text-zinc-400">
                    A streamlined, secure, and user-friendly experience designed to give you absolute control over your financial journey.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-2xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Instant Digital Application</h3>
                    <p class="mt-4 text-slate-500 dark:text-zinc-400 leading-relaxed text-sm">
                        Apply for a loan entirely online. Just specify the amount, tenure, and purpose. No excessive paperwork required.
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-2xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Real-Time Approvals</h3>
                    <p class="mt-4 text-slate-500 dark:text-zinc-400 leading-relaxed text-sm">
                        Admin reviews are processed rapidly. Track whether your application is pending, approved, or rejected instantly.
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-2xl border border-slate-200/80 dark:border-zinc-800 shadow-sm">
                    <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-20c5.385 0 9.75 4.365 9.75 9.75s-4.365 9.75-9.75 9.75S2.25 15.385 2.25 10 6.615 2.25 12 2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Seamless Repayments</h3>
                    <p class="mt-4 text-slate-500 dark:text-zinc-400 leading-relaxed text-sm">
                        Log and track repayments directly within your account. Clear logs keep you on top of your outstanding balances.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Benefits Section -->
    <section class="py-24 bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white mb-6">
                        Why Choose Our Loan Management Platform?
                    </h2>
                    <p class="text-slate-500 dark:text-zinc-400 mb-8 leading-relaxed">
                        We are transforming traditional banking processes into modern digital experiences. No branch visits, no long queues, just secure and automated lending services.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">Complete Privacy & Authorization Control</h4>
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Strict policies ensure only you have access to your personal financial records.</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">Fair and Flexible Terms</h4>
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Choose tenure and repayment amounts that align with your unique budgeting capabilities.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">Developer-Ready API Integrations</h4>
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Full-featured RESTful API endpoints using secure Sanctum authentication protocols.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="relative bg-slate-50 dark:bg-zinc-800 rounded-3xl p-8 border border-slate-200 dark:border-zinc-750 shadow-sm overflow-hidden flex flex-col justify-center items-center min-h-[350px]">
                    <div class="absolute inset-0 bg-emerald-500/5 blur-xl -z-10"></div>
                    <div class="w-full max-w-md bg-white dark:bg-zinc-900 rounded-xl shadow-lg border border-slate-200/60 dark:border-zinc-800 overflow-hidden">
                        <div class="bg-slate-900 px-6 py-4 flex items-center justify-between">
                            <span class="text-white text-sm font-semibold">Active Loan Request</span>
                            <span class="px-2 py-0.5 text-xs bg-emerald-500 text-white rounded font-medium">Approved</span>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center border-b border-slate-100 dark:border-zinc-850 pb-2">
                                <span class="text-xs text-slate-400 uppercase">Amount</span>
                                <span class="text-lg font-bold text-slate-800 dark:text-white">₹500,000.00</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-slate-100 dark:border-zinc-850 pb-2">
                                <span class="text-xs text-slate-400 uppercase">Tenure</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-zinc-300">24 Months</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-slate-400 uppercase">Monthly EMI</span>
                                <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">₹20,833.33</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="text-sm text-slate-500 dark:text-zinc-400">
                &copy; {{ date('Y') }} Loan Management System. All rights reserved.
            </span>
            <div class="flex items-center gap-6">
                <a href="#" class="text-sm text-slate-500 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-white transition">Privacy Policy</a>
                <a href="#" class="text-sm text-slate-500 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-white transition">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>
</html>
