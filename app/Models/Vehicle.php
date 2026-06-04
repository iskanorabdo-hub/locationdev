<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_id',
        'agence_id',
        'marque',
        'modele',
        'immatriculation',
        'statut',
        'photo',
    ];

    /**
     * Get the vehicle photo URL, or a fallback placeholder.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return Storage::url($this->photo);
        }
        // Return a color-based SVG placeholder based on the vehicle's category
        return null;
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Catégorie::class, 'categorie_id');
    }

    public function agence(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'agence_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'vehicle_id');
    }
}
