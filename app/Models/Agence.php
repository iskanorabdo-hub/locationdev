<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agence extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'telephone',
    ];

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'agence_id');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Reservation::class, 'agence_depart_id');
    }

    public function arrivals(): HasMany
    {
        return $this->hasMany(Reservation::class, 'agence_retour_id');
    }
}
