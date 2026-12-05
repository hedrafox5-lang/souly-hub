<?php
namespace App\Engines\E08_Rules\Controllers\Api;

use App\Engines\E08_Rules\Services\RuleEvaluatorService;
use App\Models\AutomationRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RulesApiController extends Controller
{
    public function index(RuleEvaluatorService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E08',
            'health' => $service->getHealth(),
            'data' => AutomationRule::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = AutomationRule::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(RuleEvaluatorService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
