<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Filiere
 *
 * @property string $code_filiere
 * @property string $nom_filiere
 * @property string|null $description_filiere
 * @property string|null $duree_filiere
 * @property int $id_departement
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Departement $departement
 * @property Collection|Ec[] $ecs
 * @property Collection|Niveau[] $niveaux
 * @property Collection|Ue[] $ues
 *
 * @package App\Models
 */

class Filiere extends Model
{
    use HasFactory; // permet Model::factory() (database/factories)

	protected $table = 'filiere';
	protected $primaryKey = 'code_filiere';
	public $incrementing = false;
	protected $keyType = 'string';

	protected $casts = [
		'id_departement' => 'int'
	];

	protected $fillable = [
		'code_filiere',
		'nom_filiere',
		'description_filiere',
		'duree_filiere',
		'id_departement'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class, 'id_departement');
	}

	public function ecs()
	{
		return $this->hasMany(Ec::class, 'code_filiere');
	}

	public function niveaux()
	{
		return $this->belongsToMany(Niveau::class, 'filiere_niveau', 'code_filiere', 'id_niveau')
					->withTimestamps();
	}

	public function ues()
	{
		return $this->hasMany(Ue::class, 'code_filiere');
	}

	public function evenements()
	{
		return $this->hasMany(Evenement::class, 'code_filiere');
	}
}
