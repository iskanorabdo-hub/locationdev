<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaiementRequest extends FormRequest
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
        return [
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0.01',
            'date_paiement' => 'nullable|date',
            'methode_paiement' => 'required|string|in:carte,especes,virement',
            'statut' => 'nullable|string|in:paye,en_attente,echoue',
        ];
    }
}
