<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
    ];

    // Una reseña pertenece a UN usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Una reseña pertenece a UN producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
