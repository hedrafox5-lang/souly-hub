<?php
namespace App\Engines\E06_MediaTtsStt\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\DeviceFileMedia;

class MediaTtsSttService extends AbstractSoulyEngine
{
    protected string $code = 'E06';
    protected string $name = 'محرك الصوت والملفات والحافظة';
    protected string $bindingTarget = 'apk_bound';

    public function listRecent(int $limit = 30)
    {
        return DeviceFileMedia::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return DeviceFileMedia::create($data);
    }
}
