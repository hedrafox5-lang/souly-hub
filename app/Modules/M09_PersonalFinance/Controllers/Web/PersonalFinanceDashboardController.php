<?php
namespace App\Modules\M09_PersonalFinance\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\FinanceTransaction;
use App\Modules\M09_PersonalFinance\Services\PersonalFinanceService;
use Illuminate\Routing\Controller;

class PersonalFinanceDashboardController extends Controller
{
    public function index(PersonalFinanceService $service)
    {
        return view('modules.m09_finance', [
            'moduleCode' => 'M09',
            'moduleName' => 'المالية الشخصية والتدفق النقدي',
            'summary' => $service->summary(),
            'records' => FinanceTransaction::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
