<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AnneeAcademique
 * 
 * @property int $id_annee
 * @property string $libelle_annee_academique
 * @property Carbon $date_debut_annee_academique
 * @property Carbon $date_fin_annee_academique
 * @property string $statut
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Inscription[] $inscriptions
 * @property Collection|Semestre[] $semestres
 *
 * @package App\Models
 */
class AnneeAcademique extends Model
{
	protected $table = 'annee_academique';
	protected $primaryKey = 'id_annee';

	protected $casts = [
		'date_debut_annee_academique' => 'datetime',
		'date_fin_annee_academique' => 'datetime'
	];

	protected $fillable = [
		'libelle_annee_academique',
		'date_debut_annee_academique',
		'date_fin_annee_academique',
		'statut'
	];

	public function inscriptions()
	{
		return $this->hasMany(Inscription::class, 'id_annee');
	}

	public function semestres()
	{
		return $this->hasMany(Semestre::class, 'id_annee');
	}
}
