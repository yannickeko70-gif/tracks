<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Departement
 * 
 * @property int $id_departement
 * @property string $nom_departement
 * @property string|null $description_departement
 * @property string|null $sigle_departement
 * @property string|null $logo_departement
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Filiere[] $filieres
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Departement extends Model
{
	protected $table = 'departement';
	protected $primaryKey = 'id_departement';

	protected $fillable = [
		'nom_departement',
		'description_departement',
		'sigle_departement',
		'logo_departement'
	];

	public function filieres()
	{
		return $this->hasMany(Filiere::class, 'id_departement');
	}

	public function users()
	{
		return $this->hasMany(User::class, 'id_departement');
	}
}
