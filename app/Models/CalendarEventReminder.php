<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CalendarEventReminder extends Model
{
    protected $table = 'calendar_events_reminders';

    protected $fillable = [
        'uuid',
        'contact_id',
        'title',
        'event_type',
        'start_at',
        'end_at',
        'geofence_id',
        'notify_contact_via_wa',
        'status'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'notify_contact_via_wa' => 'boolean'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function geofence()
    {
        return $this->belongsTo(Geofence::class, 'geofence_id');
    }
}
