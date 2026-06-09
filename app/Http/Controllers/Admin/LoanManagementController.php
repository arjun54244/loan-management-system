<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanManagementController extends Controller
{
    /**
     * Display the admin dashboard statistics.
     */
    public function dashboard(): View
    {
        return view('dashboard');
    }

    /**
     * List all loans with optional status filter.
     */
    public function index(Request $request): View
    {
        return view('admin.loans.index');
    }

    /**
     * Approve a pending loan.
     */
    public function approve(Loan $loan): RedirectResponse
    {
        $loan->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with(
            'success',
            'Loan approved successfully.'
        );
    }

    /**
     * Reject a pending loan.
     */
    public function reject(Loan $loan): RedirectResponse
    {
        $loan->update([
            'status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Loan rejected successfully.'
        );
    }

    /**
     * Show loan details for admin.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['user', 'repayments']);
        
        $runningBalance = (float) $loan->loan_amount;
        $repayments = $loan->repayments()
            ->oldest()
            ->get()
            ->map(function ($repayment) use (&$runningBalance) {
                $runningBalance -= (float) $repayment->amount;
                $repayment->running_balance = max(0.0, $runningBalance);
                return $repayment;
            })
            ->reverse();

        $lastPaymentDate = $loan->repayments()->latest('payment_date')->value('payment_date');

        return view('admin.loans.show', compact('loan', 'repayments', 'lastPaymentDate'));
    }

    /**
     * Show customer profile for admin.
     */
    public function customerProfile(User $user): View
    {
        abort_if(auth()->user()->cannot('view', $user), 403);
        abort_if(!$user->isCustomer(), 404);

        $user->load('loans');

        return view('admin.customers.show', compact('user'));
    }
}
