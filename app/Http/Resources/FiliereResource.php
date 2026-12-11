<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FiliereResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code_filiere'        => $this->code_filiere,
            'id_departement'      => $this->id_departement,
            'nom_filiere'         => $this->nom_filiere,
            'description_filiere' => $this->description_filiere,
            'duree_filiere'       => $this->duree_filiere,
            // Présent uniquement si le contrôleur a fait with('departement')
            'departement'         => new DepartementResource($this->whenLoaded('departement')),
            'created_at'          => $this->created_at?->toIso8601String(),
        ];
    }
}
