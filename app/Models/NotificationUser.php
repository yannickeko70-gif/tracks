<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class NotificationUser
 * 
 * @property int $id_notif
 * @property int $id_user
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Notification $notification
 * @property User $user
 *
 * @package App\Models
 */
class NotificationUser extends Model
{
	protected $table = 'notification_user';
	public $incrementing = false;

	protected $casts = [
		'id_notif' => 'int',
		'id_user' => 'int'
	];

	public function notification()
	{
		return $this->belongsTo(Notification::class, 'id_notif');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
