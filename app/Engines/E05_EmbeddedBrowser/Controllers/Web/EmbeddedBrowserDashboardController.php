<?php
namespace App\Engines\E05_EmbeddedBrowser\Controllers\Web;

use App\Engines\E05_EmbeddedBrowser\Services\EmbeddedBrowserService;
use App\Models\CapabilityHealthStatus;
use App\Models\BrowserSession;
use Illuminate\Routing\Controller;

class EmbeddedBrowserDashboardController extends Controller
{
    public function index(EmbeddedBrowserService $service)
    {
        return view('engines.e05_browser', [
            'engineCode' => 'E05',
            'engineName' => 'محرك التصفح المؤتمت المدمج',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => BrowserSession::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
