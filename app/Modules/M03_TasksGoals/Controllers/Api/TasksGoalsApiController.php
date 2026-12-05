<?php
namespace App\Modules\M03_TasksGoals\Controllers\Api;

use App\Models\Task;
use App\Modules\M03_TasksGoals\Services\TasksGoalsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TasksGoalsApiController extends Controller
{
    public function index(TasksGoalsService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = Task::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
