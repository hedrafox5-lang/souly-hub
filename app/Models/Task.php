<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'uuid',
        'goal_kpi_id',
        'parent_task_id',
        'code',
        'phase',
        'title',
        'description',
        'owner_type',
        'owner_name',
        'priority',
        'status',
        'depends_on_json',
        'due_at',
        'submitted_output',
        'comments_json'
    ];

    protected $casts = [
        'depends_on_json' => 'array',
        'due_at' => 'datetime',
        'comments_json' => 'array'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function goalKpi()
    {
        return $this->belongsTo(MasterGoalKpi::class, 'goal_kpi_id');
    }

    public function parentTask()
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }
}
