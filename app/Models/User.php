<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements JWTSubject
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
        'email',
        'password',
        'role',
        'phone',
        'image',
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
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cart() {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Where this user belongs after signing in. Admins run the panel, so they
     * land on the admin dashboard; every other account gets the customer one.
     *
     * A remembered URL (the page that sent them to the login screen) wins only
     * when this account may open it: a customer who asked for an admin page
     * first still lands on their own dashboard instead of a 403 page.
     */
    public function homeRoute(?string $intended = null): string
    {
        if ($intended && $this->mayOpen($intended)) {
            return $intended;
        }

        return $this->role === 'admin' ? route('admin.dashboard') : route('dashboard');
    }

    private function mayOpen(string $url): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        $path = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');

        return ! str_starts_with($path, '/admin');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
