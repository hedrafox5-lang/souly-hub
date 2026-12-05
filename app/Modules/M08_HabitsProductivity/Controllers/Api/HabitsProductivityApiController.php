<?php
namespace App\Modules\M08_HabitsProductivity\Controllers\Api;

use App\Models\Habit;
use App\Modules\M08_HabitsProductivity\Services\HabitsProductivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HabitsProductivityApiController extends Controller
{
    public function index(HabitsProductivityService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = Habit::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
