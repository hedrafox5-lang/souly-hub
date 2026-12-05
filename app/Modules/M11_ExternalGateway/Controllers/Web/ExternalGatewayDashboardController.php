<?php
namespace App\Modules\M11_ExternalGateway\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\ExternalApiClient;
use App\Modules\M11_ExternalGateway\Services\ExternalGatewayService;
use Illuminate\Routing\Controller;

class ExternalGatewayDashboardController extends Controller
{
    public function index(ExternalGatewayService $service)
    {
        return view('modules.m11_external_agents', [
            'moduleCode' => 'M11',
            'moduleName' => 'بوابة الوكلاء والأنظمة الخارجية',
            'summary' => $service->summary(),
            'records' => ExternalApiClient::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
