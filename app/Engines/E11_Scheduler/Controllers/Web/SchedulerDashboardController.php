<?php
namespace App\Engines\E11_Scheduler\Controllers\Web;

use App\Engines\E11_Scheduler\Services\SchedulerService;
use App\Models\CapabilityHealthStatus;
use App\Models\Task;
use Illuminate\Routing\Controller;

class SchedulerDashboardController extends Controller
{
    public function index(SchedulerService $service)
    {
        return view('engines.e11_scheduler', [
            'engineCode' => 'E11',
            'engineName' => 'محرك الجدولة والطوابير',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => Task::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
