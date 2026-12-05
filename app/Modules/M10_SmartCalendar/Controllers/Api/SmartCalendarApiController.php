<?php
namespace App\Modules\M10_SmartCalendar\Controllers\Api;

use App\Models\CalendarEventReminder;
use App\Modules\M10_SmartCalendar\Services\SmartCalendarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SmartCalendarApiController extends Controller
{
    public function index(SmartCalendarService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = CalendarEventReminder::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
