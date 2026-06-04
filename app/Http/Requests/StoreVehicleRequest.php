<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $vehicleId = $this->route('vehicle') ? (is_object($this->route('vehicle')) ? $this->route('vehicle')->id : $this->route('vehicle')) : null;

        return [
            'categorie_id' => 'required|exists:categories,id',
            'agence_id' => 'required|exists:agences,id',
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'immatriculation' => 'required|string|max:20|unique:vehicles,immatriculation,' . $vehicleId,
            'statut' => 'required|string|in:disponible,loue,maintenance',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120', // max 5MB
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format JPG, PNG ou WebP.',
            'photo.max' => 'La taille de l\'image ne doit pas dépasser 5 Mo.',
        ];
    }
}
