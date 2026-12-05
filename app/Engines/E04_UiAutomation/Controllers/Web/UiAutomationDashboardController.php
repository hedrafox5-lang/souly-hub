<?php
namespace App\Engines\E04_UiAutomation\Controllers\Web;

use App\Engines\E04_UiAutomation\Services\UiAutomationService;
use App\Models\CapabilityHealthStatus;
use App\Models\MobileMacro;
use Illuminate\Routing\Controller;

class UiAutomationDashboardController extends Controller
{
    public function index(UiAutomationService $service)
    {
        return view('engines.e04_automation', [
            'engineCode' => 'E04',
            'engineName' => 'محرك أتمتة الواجهات والماكرو وOCR',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => MobileMacro::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
