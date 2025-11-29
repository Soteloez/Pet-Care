<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccineReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pet_id',
        'vaccine_name',
        'date',
        'time',
        'notes',
        'status',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}
