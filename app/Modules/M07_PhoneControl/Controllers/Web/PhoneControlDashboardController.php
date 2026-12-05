<?php
namespace App\Modules\M07_PhoneControl\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\MobileCommand;
use App\Modules\M07_PhoneControl\Services\PhoneControlService;
use Illuminate\Routing\Controller;

class PhoneControlDashboardController extends Controller
{
    public function index(PhoneControlService $service)
    {
        return view('modules.m07_phone_control', [
            'moduleCode' => 'M07',
            'moduleName' => 'التحكم الشامل بالهاتف (MaaS)',
            'summary' => $service->summary(),
            'records' => MobileCommand::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
