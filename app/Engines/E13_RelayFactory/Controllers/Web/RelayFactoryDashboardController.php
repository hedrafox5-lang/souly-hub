<?php
namespace App\Engines\E13_RelayFactory\Controllers\Web;

use App\Engines\E13_RelayFactory\Services\RelayFactoryService;
use App\Models\CapabilityHealthStatus;
use App\Models\RelayFactoryRun;
use Illuminate\Routing\Controller;

class RelayFactoryDashboardController extends Controller
{
    public function index(RelayFactoryService $service)
    {
        return view('engines.e13_factory', [
            'engineCode' => 'E13',
            'engineName' => 'محرك المصنع الذاتي والـ Relay',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => RelayFactoryRun::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
