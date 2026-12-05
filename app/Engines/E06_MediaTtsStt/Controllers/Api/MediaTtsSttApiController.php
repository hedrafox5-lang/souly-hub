<?php
namespace App\Engines\E06_MediaTtsStt\Controllers\Api;

use App\Engines\E06_MediaTtsStt\Services\MediaTtsSttService;
use App\Models\DeviceFileMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MediaTtsSttApiController extends Controller
{
    public function index(MediaTtsSttService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E06',
            'health' => $service->getHealth(),
            'data' => DeviceFileMedia::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = DeviceFileMedia::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(MediaTtsSttService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
