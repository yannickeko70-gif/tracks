<?php

namespace App\Http\Controllers\Api;

/**
 * Messages de validation en français partagés par les contrôleurs API.
 * Chaque contrôleur fournit ses propres noms de champs via attributs().
 */
trait MessagesValidation
{
    protected function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string'   => 'Le champ :attribute doit être un texte.',
            'integer'  => 'Le champ :attribute doit être un nombre entier.',
            'array'    => 'Le champ :attribute est invalide.',
            'max'      => [
                'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
                'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
            ],
            'min'      => [
                'numeric' => 'Le champ :attribute doit être au moins :min.',
            ],
            'unique'   => 'Ce :attribute est déjà utilisé.',
            'exists'   => 'Le :attribute sélectionné est introuvable.',
        ];
    }
}
