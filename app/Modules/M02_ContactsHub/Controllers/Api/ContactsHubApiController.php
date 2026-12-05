<?php
namespace App\Modules\M02_ContactsHub\Controllers\Api;

use App\Models\Contact;
use App\Modules\M02_ContactsHub\Services\ContactsHubService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ContactsHubApiController extends Controller
{
    public function index(ContactsHubService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = Contact::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
