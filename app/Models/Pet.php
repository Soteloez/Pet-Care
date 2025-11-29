<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    // La tabla es "pets"
    protected $table = 'pets';

    // 🔥 IMPORTANTE: estos campos sí se pueden guardar con create()
    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'birth_date',
        'image_url',
        // OJO: por ahora NO pongas peso, color, genero, notas
        // porque todavía no existen en la tabla.
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Relación con usuario (dueño)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
