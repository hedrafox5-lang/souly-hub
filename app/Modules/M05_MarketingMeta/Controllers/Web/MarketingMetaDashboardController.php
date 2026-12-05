<?php
namespace App\Modules\M05_MarketingMeta\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\SocialPostQueue;
use App\Modules\M05_MarketingMeta\Services\MarketingMetaService;
use Illuminate\Routing\Controller;

class MarketingMetaDashboardController extends Controller
{
    public function index(MarketingMetaService $service)
    {
        return view('modules.m05_marketing', [
            'moduleCode' => 'M05',
            'moduleName' => 'التسويق وإعلانات ميتا والسوشيال',
            'summary' => $service->summary(),
            'records' => SocialPostQueue::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
