<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePieceInscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $inscription = $this->route('inscription');

        return $inscription && $inscription->candidat_id === auth()->id();
    }

    public function rules(): array
    {
        $inscription = $this->route('inscription');

        // Codes des pièces demandées pour la formation de cette inscription
        $codesAutorises = $inscription->formation->typesPieces->pluck('code')->all();

        return [
            'type_piece' => ['required', 'string', Rule::in($codesAutorises)],
            'fichier'    => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'type_piece.in'     => 'Ce type de pièce n’est pas demandé pour cette formation.',
            'fichier.required'  => 'Veuillez sélectionner un fichier.',
            'fichier.mimes'     => 'Formats acceptés : PDF, JPG, PNG uniquement.',
            'fichier.max'       => 'Le fichier ne doit pas dépasser 5 Mo.',
        ];
    }
}