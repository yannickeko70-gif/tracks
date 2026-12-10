<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Evenement
 * 
 * @property int $id_eve
 * @property string $libelle_eve
 * @property Carbon $date_debut
 * @property Carbon $date_fin
 * @property string $code_filiere
 * @property int $id_niveau
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property FiliereNiveau $filiere_niveau
 * @property Collection|Notification[] $notifications
 *
 * @package App\Models
 */
class Evenement extends Model
{
	protected $table = 'evenement';
	protected $primaryKey = 'id_eve';

	protected $casts = [
		'date_debut' => 'datetime',
		'date_fin' => 'datetime',
		'id_niveau' => 'int'
	];

	protected $fillable = [
		'libelle_eve',
		'date_debut',
		'date_fin',
		'code_filiere',
		'id_niveau'
	];

	public function filiere_niveau()
	{
		return $this->belongsTo(FiliereNiveau::class, 'code_filiere')
					->where('filiere_niveau.code_filiere', '=', 'evenement.code_filiere')
					->where('filiere_niveau.id_niveau', '=', 'evenement.id_niveau');
	}

	public function notifications()
	{
		return $this->hasMany(Notification::class, 'id_eve');
	}
}
