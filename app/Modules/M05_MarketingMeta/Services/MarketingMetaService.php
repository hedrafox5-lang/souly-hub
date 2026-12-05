<?php
namespace App\Modules\M05_MarketingMeta\Services;

use App\Models\SocialPostQueue;
use App\Models\CapabilityHealthStatus;

class MarketingMetaService
{
    public function summary(): array
    {
        return [
            'module' => 'M05',
            'name' => 'التسويق وإعلانات ميتا والسوشيال',
            'total_records' => SocialPostQueue::count(),
            'recent' => SocialPostQueue::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M05')->first(),
        ];
    }
}
