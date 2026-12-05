<?php
namespace App\Modules\M10_SmartCalendar\Services;

use App\Models\CalendarEventReminder;
use App\Models\CapabilityHealthStatus;

class SmartCalendarService
{
    public function summary(): array
    {
        return [
            'module' => 'M10',
            'name' => 'التقويم والمواعيد والتذكيرات',
            'total_records' => CalendarEventReminder::count(),
            'recent' => CalendarEventReminder::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M10')->first(),
        ];
    }
}
