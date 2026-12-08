<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'region'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_VOLUNTEER = 'volunteer';

    public const ROLE_NFP = 'nfp';

    public const ROLE_COMPANY = 'company';

    public const ROLE_ADMIN = 'admin';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function volunteer(): HasOne
    {
        return $this->hasOne(Volunteer::class);
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }

    public function nfp(): HasOne
    {
        return $this->hasOne(Nfp::class);
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_NFP => 'nfp-dashboard',
            self::ROLE_COMPANY => 'company-dashboard',
            self::ROLE_ADMIN => 'admin.dashboard',
            default => 'profile',
        };
    }

    public function dashboardUrl(): string
    {
        return route($this->dashboardRouteName());
    }

    public function isVolunteer(): bool
    {
        return $this->role === self::ROLE_VOLUNTEER;
    }

    public function isNfp(): bool
    {
        return $this->role === self::ROLE_NFP;
    }

    public function isCompany(): bool
    {
        return $this->role === self::ROLE_COMPANY;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
