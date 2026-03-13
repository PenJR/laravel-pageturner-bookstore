<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Ensure admins never have two-factor auth enabled.
     */
    protected static function booted()
    {
        static::saving(function (User $user) {
            if ($user->role === 'admin') {
                $user->two_factor_enabled = false;
            }
        });
    }
protected $fillable = [
'name',
'email',
'password',
'role',
'two_factor_enabled',
];
protected $hidden = [
'password',
'remember_token',
];
protected function casts(): array
{
return [
'email_verified_at' => 'datetime',
'password' => 'hashed',
'two_factor_enabled' => 'boolean',
];
}
// Relationships
public function orders()
{
return $this->hasMany(Order::class);
}
public function reviews()
{
return $this->hasMany(Review::class);
}

public function cart()
{
    return $this->hasOne(Cart::class);
}

// Helper method
public function isAdmin()
{
return $this->role === 'admin';
}
}