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
 * Class Role
 *
 * @property int $id_role
 * @property string $libelle
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Permission[] $permissions
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Role extends Model
{
    use HasFactory; // permet Model::factory() (database/factories)

	protected $table = 'role';
	protected $primaryKey = 'id_role';

	protected $fillable = [
		'libelle'
	];

	public function permissions()
	{
		return $this->belongsToMany(Permission::class, 'role_permission', 'id_role', 'id_permission')
					->withTimestamps();
	}

	public function users()
	{
		return $this->belongsToMany(User::class, 'users_role', 'id_role', 'id_user')
					->withTimestamps();
	}
}
