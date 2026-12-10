<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Seance
 * 
 * @property int $id_seance
 * @property Carbon $date
 * @property string $libelle_seance
 * @property string $statut
 * @property int $id_edt
 * @property int $id_tranche
 * @property int $id_salle
 * @property int $id_user
 * @property string $code_ec
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Ec $ec
 * @property Edt $edt
 * @property Salle $salle
 * @property Tranche $tranche
 * @property User $user
 *
 * @package App\Models
 */
class Seance extends Model
{
	protected $table = 'seance';
	protected $primaryKey = 'id_seance';

	protected $casts = [
		'date' => 'datetime',
		'id_edt' => 'int',
		'id_tranche' => 'int',
		'id_salle' => 'int',
		'id_user' => 'int'
	];

	protected $fillable = [
		'date',
		'libelle_seance',
		'statut',
		'id_edt',
		'id_tranche',
		'id_salle',
		'id_user',
		'code_ec'
	];

	public function ec()
	{
		return $this->belongsTo(Ec::class, 'code_ec');
	}

	public function edt()
	{
		return $this->belongsTo(Edt::class, 'id_edt');
	}

	public function salle()
	{
		return $this->belongsTo(Salle::class, 'id_salle');
	}

	public function tranche()
	{
		return $this->belongsTo(Tranche::class, 'id_tranche');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
