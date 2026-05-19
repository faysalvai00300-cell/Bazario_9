<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'profile_image',
        'email',
        'phone',
        'password',
        'role',
        'is_super_admin',
        'permissions',
        'otp',
        'otp_expires_at',
        'last_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
            'permissions' => 'array',
        ];
    }

    /**
     * Check if user has permission for a specific module
     */
    public function hasPermission($permission)
    {
        if ($this->is_super_admin || $this->role === 'super_admin') {
            return true;
        }

        if (empty($this->permissions)) {
            return false;
        }

        return in_array($permission, $this->permissions);
    }

    /**
     * Get the orders associated with the user.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'user_id');
    }

    public function getProfileImageUrlAttribute()
    {
        if (!$this->profile_image) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=FF6A00&color=fff&bold=true&size=128';
        }
        
        if (\Illuminate\Support\Str::startsWith($this->profile_image, ['http://', 'https://'])) {
            return $this->profile_image;
        }

        if (\Illuminate\Support\Str::startsWith($this->profile_image, '/')) {
            return asset(ltrim($this->profile_image, '/'));
        }

        return asset('storage/' . $this->profile_image);
    }
}
