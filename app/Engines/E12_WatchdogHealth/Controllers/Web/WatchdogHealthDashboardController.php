<?php
namespace App\Engines\E12_WatchdogHealth\Controllers\Web;

use App\Engines\E12_WatchdogHealth\Services\WatchdogHealthService;
use App\Models\CapabilityHealthStatus;
use Illuminate\Routing\Controller;

class WatchdogHealthDashboardController extends Controller
{
    public function index(WatchdogHealthService $service)
    {
        return view('engines.e12_monitoring', [
            'engineCode' => 'E12',
            'engineName' => 'محرك المراقبة والتشخيص',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => CapabilityHealthStatus::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
