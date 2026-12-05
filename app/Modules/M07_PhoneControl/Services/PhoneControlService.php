<?php
namespace App\Modules\M07_PhoneControl\Services;

use App\Models\MobileCommand;
use App\Models\CapabilityHealthStatus;

class PhoneControlService
{
    public function summary(): array
    {
        return [
            'module' => 'M07',
            'name' => 'التحكم الشامل بالهاتف (MaaS)',
            'total_records' => MobileCommand::count(),
            'recent' => MobileCommand::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M07')->first(),
        ];
    }
}
