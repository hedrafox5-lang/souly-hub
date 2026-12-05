<?php
namespace App\Modules\M12_CommandCenter\Services;

use App\Models\CapabilityHealthStatus;

class CommandCenterService
{
    public function summary(): array
    {
        return [
            'module' => 'M12',
            'name' => 'غرفة القيادة والمصنع الذاتي',
            'total_records' => CapabilityHealthStatus::count(),
            'recent' => CapabilityHealthStatus::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M12')->first(),
        ];
    }
}
