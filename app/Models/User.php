<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function getLoanStatsAttribute(): array
    {
        $loans = $this->loans;
        $totalBorrowed = (float) $loans->whereIn('status', ['approved', 'completed'])->sum('loan_amount');
        $totalRepaid = (float) $loans->sum('total_repaid_amount');
        $totalOutstanding = (float) $loans->where('status', 'approved')->sum('outstanding_balance');

        return [
            'total_loans' => $loans->count(),
            'active_loans' => $loans->where('status', 'approved')->count(),
            'completed_loans' => $loans->where('status', 'completed')->count(),
            'rejected_loans' => $loans->where('status', 'rejected')->count(),
            'total_borrowed' => $totalBorrowed,
            'total_repaid' => $totalRepaid,
            'total_outstanding' => $totalOutstanding,
        ];
    }
}
