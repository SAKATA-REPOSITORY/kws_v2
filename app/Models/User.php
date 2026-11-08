<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'family_branch', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'role' => UserRole::class,
        ];
    }

    /**
     * Check if the user is a Superadmin.
     */
    public function isSuperadmin(): bool
    {
        return $this->role === UserRole::Superadmin;
    }

    /**
     * Check if the user is a Kepala Keluarga.
     */
    public function isKepalaKeluarga(): bool
    {
        return $this->role === UserRole::KepalaKeluarga;
    }

    /**
     * Check if the user is a regular user.
     */
    public function isRegularUser(): bool
    {
        return $this->role === UserRole::User;
    }

    /**
     * Check if the user is an Admin or Superadmin.
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [UserRole::Superadmin, UserRole::KepalaKeluarga, UserRole::Admin], true);
    }
}
