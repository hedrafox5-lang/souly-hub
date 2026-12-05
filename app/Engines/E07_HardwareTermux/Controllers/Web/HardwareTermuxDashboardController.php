<?php
namespace App\Engines\E07_HardwareTermux\Controllers\Web;

use App\Engines\E07_HardwareTermux\Services\HardwareTermuxService;
use App\Models\CapabilityHealthStatus;
use App\Models\Geofence;
use Illuminate\Routing\Controller;

class HardwareTermuxDashboardController extends Controller
{
    public function index(HardwareTermuxService $service)
    {
        return view('engines.e07_hardware', [
            'engineCode' => 'E07',
            'engineName' => 'محرك العتاد والموقع وTermux',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => Geofence::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
