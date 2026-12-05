<?php
namespace App\Modules\M03_TasksGoals\Services;

use App\Models\Task;
use App\Models\CapabilityHealthStatus;

class TasksGoalsService
{
    public function summary(): array
    {
        return [
            'module' => 'M03',
            'name' => 'المهام والأهداف ومقاييس النجاح',
            'total_records' => Task::count(),
            'recent' => Task::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M03')->first(),
        ];
    }
}
