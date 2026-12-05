<?php
namespace App\Modules\M04_WhatsappOps\Services;

use App\Models\WaConversation;
use App\Models\CapabilityHealthStatus;

class WhatsappOpsService
{
    public function summary(): array
    {
        return [
            'module' => 'M04',
            'name' => 'عمليات الواتساب وSouly Chat',
            'total_records' => WaConversation::count(),
            'recent' => WaConversation::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M04')->first(),
        ];
    }
}
