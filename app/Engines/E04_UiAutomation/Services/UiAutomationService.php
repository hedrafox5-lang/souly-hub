<?php
namespace App\Engines\E04_UiAutomation\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\MobileMacro;

class UiAutomationService extends AbstractSoulyEngine
{
    protected string $code = 'E04';
    protected string $name = 'محرك أتمتة الواجهات والماكرو وOCR';
    protected string $bindingTarget = 'apk_bound';

    public function listRecent(int $limit = 30)
    {
        return MobileMacro::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return MobileMacro::create($data);
    }
}
