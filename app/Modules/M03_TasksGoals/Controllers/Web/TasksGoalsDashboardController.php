<?php
namespace App\Modules\M03_TasksGoals\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\Task;
use App\Modules\M03_TasksGoals\Services\TasksGoalsService;
use Illuminate\Routing\Controller;

class TasksGoalsDashboardController extends Controller
{
    public function index(TasksGoalsService $service)
    {
        return view('modules.m03_tasks', [
            'moduleCode' => 'M03',
            'moduleName' => 'المهام والأهداف ومقاييس النجاح',
            'summary' => $service->summary(),
            'records' => Task::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
