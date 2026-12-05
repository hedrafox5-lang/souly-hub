<?php
namespace App\Engines\E01_TelephonyIvr\Controllers\Web;

use App\Engines\E01_TelephonyIvr\Services\TelephonyIvrService;
use App\Models\CapabilityHealthStatus;
use App\Models\CallSession;
use Illuminate\Routing\Controller;

class TelephonyIvrDashboardController extends Controller
{
    public function index(TelephonyIvrService $service)
    {
        return view('engines.e01_voice', [
            'engineCode' => 'E01',
            'engineName' => 'محرك الاتصالات والـ IVR',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => CallSession::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
