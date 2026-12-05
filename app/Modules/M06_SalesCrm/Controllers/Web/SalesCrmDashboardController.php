<?php
namespace App\Modules\M06_SalesCrm\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\SalesDeal;
use App\Modules\M06_SalesCrm\Services\SalesCrmService;
use Illuminate\Routing\Controller;

class SalesCrmDashboardController extends Controller
{
    public function index(SalesCrmService $service)
    {
        return view('modules.m06_sales', [
            'moduleCode' => 'M06',
            'moduleName' => 'المبيعات وخط الأنابيب والمنتجات',
            'summary' => $service->summary(),
            'records' => SalesDeal::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
