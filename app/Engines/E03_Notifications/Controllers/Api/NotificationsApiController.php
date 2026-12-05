<?php
namespace App\Engines\E03_Notifications\Controllers\Api;

use App\Engines\E03_Notifications\Services\NotificationsService;
use App\Models\CapturedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationsApiController extends Controller
{
    public function index(NotificationsService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E03',
            'health' => $service->getHealth(),
            'data' => CapturedNotification::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = CapturedNotification::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(NotificationsService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
