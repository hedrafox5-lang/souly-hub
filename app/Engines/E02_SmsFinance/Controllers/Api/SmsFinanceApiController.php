<?php
namespace App\Engines\E02_SmsFinance\Controllers\Api;

use App\Engines\E02_SmsFinance\Services\SmsFinanceService;
use App\Models\SmsMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SmsFinanceApiController extends Controller
{
    public function index(SmsFinanceService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E02',
            'health' => $service->getHealth(),
            'data' => SmsMessage::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = SmsMessage::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(SmsFinanceService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
