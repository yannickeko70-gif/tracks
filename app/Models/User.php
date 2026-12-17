<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;


/**
 * Class User
 *
 * @property int $id_user
 * @property string $name_user
 * @property string|null $last_name_user
 * @property string $email
 * @property string $matricule
 * @property string $phone_number
 * @property Carbon $date_of_birth
 * @property string $sexe
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property int $id_departement
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Departement $departement
 * @property Collection|Enseigner[] $enseigners
 * @property Collection|Inscription[] $inscriptions
 * @property Collection|Notification[] $notifications
 * @property Collection|Seance[] $seances
 * @property Collection|Role[] $roles
 *
 * @package App\Models
 */
class User extends Authenticatable implements JWTSubject
{
	use HasApiTokens; // Sanctum : createToken(), tokens(), currentAccessToken()
    use HasFactory;   // permet User::factory()

	protected $table = 'users';
	protected $primaryKey = 'id_user';

	protected $casts = [
		'date_of_birth' => 'datetime',
		'email_verified_at' => 'datetime',
		'id_departement' => 'int',
		'password' => 'hashed', // le mot de passe est haché automatiquement à l'enregistrement
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name_user',
		'last_name_user',
		'email',
		'matricule',
		'phone_number',
		'date_of_birth',
		'sexe',
		'email_verified_at',
		'password',
		'remember_token',
		'id_departement'
	];

    // ----- Rôles -----

	// Libellés des rôles de l'utilisateur, ex. ['admin']
	public function nomsDesRoles(): array
	{
		return $this->roles->pluck('libelle_role')->all();
	}

	// true si l'utilisateur possède au moins un des rôles demandés
	public function aUnRole(array $roles): bool
	{
		return $this->roles()->whereIn('libelle_role', $roles)->exists();
	}

	// ----- JWT : méthodes imposées par l'interface JWTSubject -----

	// Valeur placée dans le champ "sub" (sujet) du jeton : l'identifiant de l'utilisateur
	public function getJWTIdentifier()
	{
		return $this->getKey();
	}

	// Informations supplémentaires ajoutées au jeton (lisibles par tous : rien de secret !)
	public function getJWTCustomClaims(): array
	{
		return ['email' => $this->email];
	}

	// ----- Relations (inchangées) -----

	public function departement()
	{
		return $this->belongsTo(Departement::class, 'id_departement');
	}

	public function enseigner()
	{
		return $this->hasOne(Enseigner::class, 'id_user');
	}

	public function inscriptions()
	{
		return $this->hasMany(Inscription::class, 'id_user');
	}

	public function seances()
	{
		return $this->hasMany(Seance::class, 'id_user');
	}

	public function notifications()
	{
		return $this->belongsToMany(Notification::class, 'user_notification', 'id_user', 'id_notification')
					->withTimestamps();
	}

	public function roles()
	{
		return $this->belongsToMany(Role::class, 'user_role', 'id_user', 'id_role')
					->withTimestamps();
	}
}
