<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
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
        $clientId = $this->route('client') ? (is_object($this->route('client')) ? $this->route('client')->id : $this->route('client')) : null;

        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $clientId,
            'telephone' => 'required|string|max:20',
            'permis_conduire' => 'required|string|max:50|unique:clients,permis_conduire,' . $clientId,
        ];
    }
}
