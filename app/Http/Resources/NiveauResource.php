<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NiveauResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_niveau'      => $this->id_niveau,
            'libelle_niveau' => $this->libelle_niveau,
            // Filières dans lesquelles ce niveau existe (table filiere_niveau), si chargées
            'filieres'       => FiliereResource::collection($this->whenLoaded('filieres')),
            'classes_count'  => $this->whenCounted('classes'),
            'created_at'     => $this->created_at?->toIso8601String(),
        ];
    }
}
