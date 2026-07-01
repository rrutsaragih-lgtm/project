<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ===== RELASI =====
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id');
    }

    // ===== SCOPE =====
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // ===== HELPER =====
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isKepsek(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'          => 'Administrator',
            'guru'           => 'Guru',
            'kepala_sekolah' => 'Kepala Sekolah',
            default          => ucfirst($this->role),
        };
    }

    // Contoh penggunaan di Blade:
    // {{ auth()->user()->role_label }} -> "Administrator"
}