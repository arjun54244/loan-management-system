<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreRepaymentRequest;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;       

class RepaymentController extends Controller
{
    /**
     * Display a listing of repayments for the loan.
     */
    public function index(Loan $loan): View
    {
        abort_if(
            $loan->user_id !== auth()->id(),
            403
        );

        $repayments = $loan->repayments()
            ->latest()
            ->get();

        return view(
            'repayments.index',
            compact('loan', 'repayments')
        );
    }

    /**
     * Store a newly created repayment in storage.
     */
    public function store(StoreRepaymentRequest $request, Loan $loan): RedirectResponse
    {
        abort_if(
            $loan->user_id !== auth()->id(),
            403
        );

        abort_if(
            $loan->status !== 'approved',
            400,
            'Repayments can only be made for approved loans.'
        );

        // Validate amount against outstanding balance
        $validated = $request->validated();
        $amount = $validated['amount'];
        if ($amount <= 0) {
            return back()->with('error', 'Payment amount must be greater than zero.');
        }
        if ($amount > $loan->outstanding_balance) {
            return back()->with('error', 'Payment exceeds outstanding balance.');
        }

        $loan->repayments()->create([
            'amount' => $amount,
            'payment_date' => now()->toDateString(),
        ]);

        // Recalculate balances and possibly complete loan
        $loan->updateBalance();

        return back()->with('success', 'Payment recorded successfully.');
    }
}
