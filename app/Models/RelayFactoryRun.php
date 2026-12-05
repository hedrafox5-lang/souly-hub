<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelayFactoryRun extends Model
{
    protected $table = 'relay_factory_runs';

    protected $fillable = [
        'task_code',
        'assigned_worker_account',
        'branch_name',
        'pr_or_commit_sha',
        'test_results_json',
        'qa_status',
        'qa_notes',
        'deployed_by',
        'deployed_at'
    ];

    protected $casts = [
        'test_results_json' => 'array',
        'deployed_at' => 'datetime'
    ];
}
