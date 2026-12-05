<?php
namespace App\Modules\M02_ContactsHub\Services;

use App\Models\Contact;
use App\Models\CapabilityHealthStatus;

class ContactsHubService
{
    public function summary(): array
    {
        return [
            'module' => 'M02',
            'name' => 'جهات الاتصال الذكية (ContactsHub 360°)',
            'total_records' => Contact::count(),
            'recent' => Contact::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M02')->first(),
        ];
    }
}
