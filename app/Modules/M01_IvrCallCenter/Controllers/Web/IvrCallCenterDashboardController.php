<?php
namespace App\Modules\M01_IvrCallCenter\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\IvrTree;
use App\Modules\M01_IvrCallCenter\Services\IvrCallCenterService;
use Illuminate\Routing\Controller;

class IvrCallCenterDashboardController extends Controller
{
    public function index(IvrCallCenterService $service)
    {
        return view('modules.m01_ivr', [
            'moduleCode' => 'M01',
            'moduleName' => 'الكول سنتر والرد الآلي الذكي (IVR)',
            'summary' => $service->summary(),
            'records' => IvrTree::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
