<?php
namespace App\Modules\M01_IvrCallCenter\Services;

use App\Models\IvrTree;
use App\Models\CapabilityHealthStatus;

class IvrCallCenterService
{
    public function summary(): array
    {
        return [
            'module' => 'M01',
            'name' => 'الكول سنتر والرد الآلي الذكي (IVR)',
            'total_records' => IvrTree::count(),
            'recent' => IvrTree::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M01')->first(),
        ];
    }
}
