<?php
namespace App\Engines\E05_EmbeddedBrowser\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\BrowserSession;

class EmbeddedBrowserService extends AbstractSoulyEngine
{
    protected string $code = 'E05';
    protected string $name = 'محرك التصفح المؤتمت المدمج';
    protected string $bindingTarget = 'apk_bound';

    public function listRecent(int $limit = 30)
    {
        return BrowserSession::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return BrowserSession::create($data);
    }
}
