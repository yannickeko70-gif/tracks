<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Notification
 * 
 * @property int $id_notif
 * @property string $description
 * @property string $motif
 * @property Carbon $date
 * @property Carbon $heure
 * @property int $id_eve
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Evenement $evenement
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Notification extends Model
{
	protected $table = 'notification';
	protected $primaryKey = 'id_notif';

	protected $casts = [
		'date' => 'datetime',
		'heure' => 'datetime',
		'id_eve' => 'int'
	];

	protected $fillable = [
		'description',
		'motif',
		'date',
		'heure',
		'id_eve'
	];

	public function evenement()
	{
		return $this->belongsTo(Evenement::class, 'id_eve');
	}

	public function users()
	{
		return $this->belongsToMany(User::class, 'notification_user', 'id_notif', 'id_user')
					->withTimestamps();
	}
}
