<?php
namespace App\Modules\M08_HabitsProductivity\Services;

use App\Models\Habit;
use App\Models\CapabilityHealthStatus;

class HabitsProductivityService
{
    public function summary(): array
    {
        return [
            'module' => 'M08',
            'name' => 'العادات والروتين والمذكرات',
            'total_records' => Habit::count(),
            'recent' => Habit::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M08')->first(),
        ];
    }
}
