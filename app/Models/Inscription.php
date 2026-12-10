<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Inscription
 * 
 * @property int $id_inscription
 * @property Carbon $date_inscription
 * @property string $statut_inscription
 * @property int $id_user
 * @property string $code_classe
 * @property int $id_annee
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Classe $classe
 * @property AnneeAcademique $annee_academique
 * @property User $user
 *
 * @package App\Models
 */
class Inscription extends Model
{
	protected $table = 'inscription';
	protected $primaryKey = 'id_inscription';

	protected $casts = [
		'date_inscription' => 'datetime',
		'id_user' => 'int',
		'id_annee' => 'int'
	];

	protected $fillable = [
		'date_inscription',
		'statut_inscription',
		'id_user',
		'code_classe',
		'id_annee'
	];

	public function classe()
	{
		return $this->belongsTo(Classe::class, 'code_classe');
	}

	public function annee_academique()
	{
		return $this->belongsTo(AnneeAcademique::class, 'id_annee');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
