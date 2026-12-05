<?php
namespace App\Engines\E09_Omnichannel\Controllers\Web;

use App\Engines\E09_Omnichannel\Services\OmnichannelService;
use App\Models\CapabilityHealthStatus;
use App\Models\WaConversation;
use Illuminate\Routing\Controller;

class OmnichannelDashboardController extends Controller
{
    public function index(OmnichannelService $service)
    {
        return view('engines.e09_channels', [
            'engineCode' => 'E09',
            'engineName' => 'محرك التواصل متعدد القنوات',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => WaConversation::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
