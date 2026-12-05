<?php
namespace App\Engines\E10_AiCouncil\Controllers\Web;

use App\Engines\E10_AiCouncil\Services\AiCouncilService;
use App\Models\CapabilityHealthStatus;
use App\Models\AiAgent;
use Illuminate\Routing\Controller;

class AiCouncilDashboardController extends Controller
{
    public function index(AiCouncilService $service)
    {
        return view('engines.e10_agents', [
            'engineCode' => 'E10',
            'engineName' => 'محرك الوكلاء والمجلس الخماسي',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => AiAgent::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
