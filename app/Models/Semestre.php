<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Semestre
 * 
 * @property int $id_sem
 * @property int $nbre_sem
 * @property int $id_annee
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property AnneeAcademique $annee_academique
 *
 * @package App\Models
 */
class Semestre extends Model
{
	protected $table = 'semestre';
	protected $primaryKey = 'id_sem';

	protected $casts = [
		'nbre_sem' => 'int',
		'id_annee' => 'int'
	];

	protected $fillable = [
		'nbre_sem',
		'id_annee'
	];

	public function annee_academique()
	{
		return $this->belongsTo(AnneeAcademique::class, 'id_annee');
	}
}
