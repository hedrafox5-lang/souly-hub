<?php
namespace App\Engines\E08_Rules\Controllers\Web;

use App\Engines\E08_Rules\Services\RuleEvaluatorService;
use App\Models\CapabilityHealthStatus;
use App\Models\AutomationRule;
use Illuminate\Routing\Controller;

class RulesDashboardController extends Controller
{
    public function index(RuleEvaluatorService $service)
    {
        return view('engines.e08_rules', [
            'engineCode' => 'E08',
            'engineName' => 'محرك القواعد الشامل IF/THEN/ELSE',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => AutomationRule::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
