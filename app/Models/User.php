<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** @mixin \Illuminate\Database\Eloquent\Model */
class User extends Authenticatable
{

    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    // Mascotas
    public function pets()
    {
        return $this->hasMany(Pet::class);
    }
public function getIsAdminAttribute()
{
    return str_ends_with($this->email, '@petcare.com');
}
    // Órdenes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Reseñas
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Favoritos
    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'favorites');
    }


}
