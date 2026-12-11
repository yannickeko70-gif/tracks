<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartementResource extends JsonResource
{
    /**
     * Transforme un département en tableau JSON envoyé au frontend.
     */
    public function toArray(Request $request): array
    {
        return [
            'id_departement'          => $this->id_departement,
            'nom_departement'         => $this->nom_departement,
            'sigle_departement'       => $this->sigle_departement,
            'description_departement' => $this->description_departement,
            // En base : "logo/GI.png"  →  dans le JSON : "http://127.0.0.1:8000/storage/logo/GI.png"
            'logo_departement'        => $this->logo_departement
                                            ? asset('storage/' . $this->logo_departement)
                                            : null,
            // Présent uniquement si le contrôleur a fait withCount / loadCount('filieres')
            'filieres_count'          => $this->whenCounted('filieres'),
            'created_at'              => $this->created_at?->toIso8601String(),
        ];
    }
}
