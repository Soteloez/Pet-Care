<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    // La tabla es "pets"
    protected $table = 'pets';

    // 🔥 CAMPOS CORREGIDOS Y COMPLETOS
    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'birth_date',
        'gender',      // <-- agregado
        'weight',      // <-- agregado
        'color',       // <-- agregado
        'notes',       // <-- agregado
        'image_url',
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