<?php
namespace App\Engines\E03_Notifications\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\CapturedNotification;

class NotificationsService extends AbstractSoulyEngine
{
    protected string $code = 'E03';
    protected string $name = 'محرك الإشعارات والمحذوفات';
    protected string $bindingTarget = 'apk_bound';

    public function listRecent(int $limit = 30)
    {
        return CapturedNotification::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return CapturedNotification::create($data);
    }
}
