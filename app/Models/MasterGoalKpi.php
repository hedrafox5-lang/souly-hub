<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterGoalKpi extends Model
{
    protected $table = 'master_goals_kpis';

    protected $fillable = [
        'code',
        'title',
        'source',
        'target_metric',
        'current_progress_pct',
        'status',
        'verification_evidence'
    ];

    protected $casts = [
        'current_progress_pct' => 'decimal:2'
    ];
}
