<?php
namespace App\Engines\E11_Scheduler\Controllers\Api;

use App\Engines\E11_Scheduler\Services\SchedulerService;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SchedulerApiController extends Controller
{
    public function index(SchedulerService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E11',
            'health' => $service->getHealth(),
            'data' => Task::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = Task::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(SchedulerService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
