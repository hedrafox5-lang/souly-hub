<?php
namespace App\Modules\M04_WhatsappOps\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\WaConversation;
use App\Modules\M04_WhatsappOps\Services\WhatsappOpsService;
use Illuminate\Routing\Controller;

class WhatsappOpsDashboardController extends Controller
{
    public function index(WhatsappOpsService $service)
    {
        return view('modules.m04_whatsapp', [
            'moduleCode' => 'M04',
            'moduleName' => 'عمليات الواتساب وSouly Chat',
            'summary' => $service->summary(),
            'records' => WaConversation::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
