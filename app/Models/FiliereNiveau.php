<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class FiliereNiveau
 * 
 * @property string $code_filiere
 * @property int $id_niveau
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Filiere $filiere
 * @property Niveau $niveau
 * @property Collection|Evenement[] $evenements
 *
 * @package App\Models
 */
class FiliereNiveau extends Model
{
	protected $table = 'filiere_niveau';
	public $incrementing = false;

	protected $casts = [
		'id_niveau' => 'int'
	];

	public function filiere()
	{
		return $this->belongsTo(Filiere::class, 'code_filiere');
	}

	public function niveau()
	{
		return $this->belongsTo(Niveau::class, 'id_niveau');
	}

	public function evenements()
	{
		return $this->hasMany(Evenement::class, 'code_filiere');
	}
}
