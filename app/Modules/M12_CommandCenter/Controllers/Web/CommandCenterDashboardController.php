<?php
namespace App\Modules\M12_CommandCenter\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Modules\M12_CommandCenter\Services\CommandCenterService;
use Illuminate\Routing\Controller;

class CommandCenterDashboardController extends Controller
{
    public function index(CommandCenterService $service)
    {
        return view('modules.m12_command_center', [
            'moduleCode' => 'M12',
            'moduleName' => 'غرفة القيادة والمصنع الذاتي',
            'summary' => $service->summary(),
            'records' => CapabilityHealthStatus::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
