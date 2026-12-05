<?php
namespace App\Modules\M02_ContactsHub\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\Contact;
use App\Modules\M02_ContactsHub\Services\ContactsHubService;
use Illuminate\Routing\Controller;

class ContactsHubDashboardController extends Controller
{
    public function index(ContactsHubService $service)
    {
        return view('modules.m02_contacts', [
            'moduleCode' => 'M02',
            'moduleName' => 'جهات الاتصال الذكية (ContactsHub 360°)',
            'summary' => $service->summary(),
            'records' => Contact::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
