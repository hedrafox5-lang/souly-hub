<?php
namespace App\Modules\M05_MarketingMeta\Controllers\Api;

use App\Models\SocialPostQueue;
use App\Modules\M05_MarketingMeta\Services\MarketingMetaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MarketingMetaApiController extends Controller
{
    public function index(MarketingMetaService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = SocialPostQueue::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
