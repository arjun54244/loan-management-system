<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    /**
     * Display the customer dashboard or redirect admin users.
     */
    public function dashboard(): RedirectResponse|View
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $userId = $user->id;

        $stats = [
            'total_loans' => Loan::where('user_id', $userId)->count(),

            'approved_loans' => Loan::where('user_id', $userId)
                ->where('status', 'approved')
                ->count(),

            'pending_loans' => Loan::where('user_id', $userId)
                ->where('status', 'pending')
                ->count(),
        ];

        return view('userdashboard', compact('stats'));
    }
}
