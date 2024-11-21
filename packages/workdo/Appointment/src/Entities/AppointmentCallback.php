<?php

namespace Workdo\Appointment\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppointmentCallback extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'unique_id',
        'user_id',
        'appointment_id',
        'reason',
        'date',
        'start_time',
        'end_time',
        'start_url',
        'join_url',
        'workspace',
        'created_by'
    ];

    protected static function newFactory()
    {
        return \Workdo\Appointment\Database\factories\AppointmentCallbackFactory::new();
    }

    public function appointment()
    {
        return $this->hasOne('Workdo\Appointment\Entities\Appointment', 'id', 'appointment_id');
    }

    public function schedule()
    {
        return $this->hasOne('Workdo\Appointment\Entities\Schedule', 'id', 'schedule_id');
    }

    public function creatorName()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function users()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
