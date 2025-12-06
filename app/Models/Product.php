<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * ¡LA LÍNEA NUEVA!
     * Forzamos al Modelo a que sepa que su tabla se llama "products"
     */
    protected $table = 'products';

    /**
     * Los campos que SÍ se pueden llenar masivamente.
     */
   protected $fillable = [
    'name',
    'description',
    'price',
    'sale_price',
    'stock',
    'image_url',

    // filtros
    'main_category',   // comida, juguetes, accesorios, higiene
    'animal',          // perro, gato, otros
    'edad',            // si la usas
    'peso',            // si la usas
    'size',            // S, M, L, XL
];


    /**
     * Un Producto pertenece a UNA Categoría.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Un Producto tiene muchas Reseñas.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function favorites()
{
    return $this->hasMany(\App\Models\Favorite::class);
}

public function isFavoritedBy($user): bool
{
    if (!$user) return false;

    return $this->favorites()->where('user_id', $user->id)->exists();
}
 
}
