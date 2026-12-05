<?php
namespace App\Modules\M08_HabitsProductivity\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\Habit;
use App\Modules\M08_HabitsProductivity\Services\HabitsProductivityService;
use Illuminate\Routing\Controller;

class HabitsProductivityDashboardController extends Controller
{
    public function index(HabitsProductivityService $service)
    {
        return view('modules.m08_habits', [
            'moduleCode' => 'M08',
            'moduleName' => 'العادات والروتين والمذكرات',
            'summary' => $service->summary(),
            'records' => Habit::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
