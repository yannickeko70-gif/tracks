<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClasseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code_classe'   => $this->code_classe,
            'id_niveau'     => $this->id_niveau,
            'nbre_etudiant' => $this->nbre_etudiant,
            'niveau'        => new NiveauResource($this->whenLoaded('niveau')),
            'created_at'    => $this->created_at?->toIso8601String(),
        ];
    }
}
