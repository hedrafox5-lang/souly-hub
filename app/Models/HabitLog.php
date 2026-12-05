<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $table = 'habit_logs';

    protected $fillable = [
        'habit_id',
        'log_date',
        'completed_count',
        'note'
    ];

    protected $casts = [
        
    ];

    public function habit()
    {
        return $this->belongsTo(Habit::class, 'habit_id');
    }
}
