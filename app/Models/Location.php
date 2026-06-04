<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Location extends Reservation
{
    protected $table = 'reservations';

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::addGlobalScope('active_rentals', function (Builder $builder) {
            $builder->where('statut', 'confirmee');
        });
    }
}
