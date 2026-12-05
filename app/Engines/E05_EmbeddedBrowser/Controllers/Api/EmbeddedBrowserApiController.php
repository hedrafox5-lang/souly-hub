<?php
namespace App\Engines\E05_EmbeddedBrowser\Controllers\Api;

use App\Engines\E05_EmbeddedBrowser\Services\EmbeddedBrowserService;
use App\Models\BrowserSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmbeddedBrowserApiController extends Controller
{
    public function index(EmbeddedBrowserService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E05',
            'health' => $service->getHealth(),
            'data' => BrowserSession::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = BrowserSession::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(EmbeddedBrowserService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
