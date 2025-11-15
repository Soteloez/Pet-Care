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
        'category_id',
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
}
