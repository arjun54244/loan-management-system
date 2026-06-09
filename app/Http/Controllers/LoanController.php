<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoanController extends Controller
{
    /**
     * Display a listing of the customer's loans.
     */
    public function index(): View
    {
        $loans = Loan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new loan.
     */
    public function create(): View
    {
        return view('loans.create');
    }

    /**
     * Store a newly created loan in storage.
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Loan::create([
            'user_id' => auth()->id(),
            'loan_amount' => $validated['loan_amount'],
            'tenure_months' => $validated['tenure_months'],
            'purpose' => $validated['purpose'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('loans.index')
            ->with('success', 'Loan application submitted successfully.');
    }

    /**
     * Display the specified loan.
     */
    public function show(Loan $loan): View
    {
        abort_if(
            auth()->user()->cannot('view', $loan),
            403
        );

        return view('loans.show', compact('loan'));
    }
}
