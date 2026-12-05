<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MobileGatewayApiController;

Route::prefix('v1')->middleware(['souly.token'])->group(function () {
    // Live Health Mini-Widgets & Engine Toggles (DOC 02)
    Route::get('/engine/status/{code}', [MobileGatewayApiController::class, 'engineStatus']);
    Route::post('/engine/toggle', [MobileGatewayApiController::class, 'toggleEngine']);
    Route::get('/health/matrix', [MobileGatewayApiController::class, 'healthMatrix']);
    Route::post('/hitl/{uuid}/decide', [MobileGatewayApiController::class, 'decideHitl']);

    // Mobile Gateway for Souly Hands v2 (DOC 04 & DOC 05)
    Route::prefix('mobile')->group(function () {
        Route::post('/heartbeat', [MobileGatewayApiController::class, 'heartbeat']);
        Route::post('/calls/incoming', [MobileGatewayApiController::class, 'incomingCall']);
        Route::post('/calls/{uuid}/input', [MobileGatewayApiController::class, 'callInput']);
        Route::post('/notifications/listener', [MobileGatewayApiController::class, 'notificationListener']);
        Route::post('/commands', [MobileGatewayApiController::class, 'enqueueCommand']);
        Route::post('/commands/{id}/response', [MobileGatewayApiController::class, 'commandResponse']);
        Route::get('/app/latest', [MobileGatewayApiController::class, 'latestApk']);
    });
    Route::post('/sms/incoming', [MobileGatewayApiController::class, 'incomingSms']);

    // 14 Shared Engines REST APIs
    Route::get('/engines/e01', [\App\Engines\E01_TelephonyIvr\Controllers\Api\TelephonyIvrApiController::class, 'index']);
    Route::post('/engines/e01', [\App\Engines\E01_TelephonyIvr\Controllers\Api\TelephonyIvrApiController::class, 'store']);
    Route::post('/engines/e01/ping', [\App\Engines\E01_TelephonyIvr\Controllers\Api\TelephonyIvrApiController::class, 'ping']);
    Route::get('/engines/e02', [\App\Engines\E02_SmsFinance\Controllers\Api\SmsFinanceApiController::class, 'index']);
    Route::post('/engines/e02', [\App\Engines\E02_SmsFinance\Controllers\Api\SmsFinanceApiController::class, 'store']);
    Route::post('/engines/e02/ping', [\App\Engines\E02_SmsFinance\Controllers\Api\SmsFinanceApiController::class, 'ping']);
    Route::get('/engines/e03', [\App\Engines\E03_Notifications\Controllers\Api\NotificationsApiController::class, 'index']);
    Route::post('/engines/e03', [\App\Engines\E03_Notifications\Controllers\Api\NotificationsApiController::class, 'store']);
    Route::post('/engines/e03/ping', [\App\Engines\E03_Notifications\Controllers\Api\NotificationsApiController::class, 'ping']);
    Route::get('/engines/e04', [\App\Engines\E04_UiAutomation\Controllers\Api\UiAutomationApiController::class, 'index']);
    Route::post('/engines/e04', [\App\Engines\E04_UiAutomation\Controllers\Api\UiAutomationApiController::class, 'store']);
    Route::post('/engines/e04/ping', [\App\Engines\E04_UiAutomation\Controllers\Api\UiAutomationApiController::class, 'ping']);
    Route::get('/engines/e05', [\App\Engines\E05_EmbeddedBrowser\Controllers\Api\EmbeddedBrowserApiController::class, 'index']);
    Route::post('/engines/e05', [\App\Engines\E05_EmbeddedBrowser\Controllers\Api\EmbeddedBrowserApiController::class, 'store']);
    Route::post('/engines/e05/ping', [\App\Engines\E05_EmbeddedBrowser\Controllers\Api\EmbeddedBrowserApiController::class, 'ping']);
    Route::get('/engines/e06', [\App\Engines\E06_MediaTtsStt\Controllers\Api\MediaTtsSttApiController::class, 'index']);
    Route::post('/engines/e06', [\App\Engines\E06_MediaTtsStt\Controllers\Api\MediaTtsSttApiController::class, 'store']);
    Route::post('/engines/e06/ping', [\App\Engines\E06_MediaTtsStt\Controllers\Api\MediaTtsSttApiController::class, 'ping']);
    Route::get('/engines/e07', [\App\Engines\E07_HardwareTermux\Controllers\Api\HardwareTermuxApiController::class, 'index']);
    Route::post('/engines/e07', [\App\Engines\E07_HardwareTermux\Controllers\Api\HardwareTermuxApiController::class, 'store']);
    Route::post('/engines/e07/ping', [\App\Engines\E07_HardwareTermux\Controllers\Api\HardwareTermuxApiController::class, 'ping']);
    Route::get('/engines/e08', [\App\Engines\E08_Rules\Controllers\Api\RulesApiController::class, 'index']);
    Route::post('/engines/e08', [\App\Engines\E08_Rules\Controllers\Api\RulesApiController::class, 'store']);
    Route::post('/engines/e08/ping', [\App\Engines\E08_Rules\Controllers\Api\RulesApiController::class, 'ping']);
    Route::get('/engines/e09', [\App\Engines\E09_Omnichannel\Controllers\Api\OmnichannelApiController::class, 'index']);
    Route::post('/engines/e09', [\App\Engines\E09_Omnichannel\Controllers\Api\OmnichannelApiController::class, 'store']);
    Route::post('/engines/e09/ping', [\App\Engines\E09_Omnichannel\Controllers\Api\OmnichannelApiController::class, 'ping']);
    Route::get('/engines/e10', [\App\Engines\E10_AiCouncil\Controllers\Api\AiCouncilApiController::class, 'index']);
    Route::post('/engines/e10', [\App\Engines\E10_AiCouncil\Controllers\Api\AiCouncilApiController::class, 'store']);
    Route::post('/engines/e10/ping', [\App\Engines\E10_AiCouncil\Controllers\Api\AiCouncilApiController::class, 'ping']);
    Route::get('/engines/e11', [\App\Engines\E11_Scheduler\Controllers\Api\SchedulerApiController::class, 'index']);
    Route::post('/engines/e11', [\App\Engines\E11_Scheduler\Controllers\Api\SchedulerApiController::class, 'store']);
    Route::post('/engines/e11/ping', [\App\Engines\E11_Scheduler\Controllers\Api\SchedulerApiController::class, 'ping']);
    Route::get('/engines/e12', [\App\Engines\E12_WatchdogHealth\Controllers\Api\WatchdogHealthApiController::class, 'index']);
    Route::post('/engines/e12', [\App\Engines\E12_WatchdogHealth\Controllers\Api\WatchdogHealthApiController::class, 'store']);
    Route::post('/engines/e12/ping', [\App\Engines\E12_WatchdogHealth\Controllers\Api\WatchdogHealthApiController::class, 'ping']);
    Route::get('/engines/e13', [\App\Engines\E13_RelayFactory\Controllers\Api\RelayFactoryApiController::class, 'index']);
    Route::post('/engines/e13', [\App\Engines\E13_RelayFactory\Controllers\Api\RelayFactoryApiController::class, 'store']);
    Route::post('/engines/e13/ping', [\App\Engines\E13_RelayFactory\Controllers\Api\RelayFactoryApiController::class, 'ping']);
    Route::get('/engines/e14', [\App\Engines\E14_SecurityBackup\Controllers\Api\SecurityBackupApiController::class, 'index']);
    Route::post('/engines/e14', [\App\Engines\E14_SecurityBackup\Controllers\Api\SecurityBackupApiController::class, 'store']);
    Route::post('/engines/e14/ping', [\App\Engines\E14_SecurityBackup\Controllers\Api\SecurityBackupApiController::class, 'ping']);

    // 12 Independent Business Modules REST APIs
    Route::get('/modules/ivr', [\App\Modules\M01_IvrCallCenter\Controllers\Api\IvrCallCenterApiController::class, 'index']);
    Route::post('/modules/ivr', [\App\Modules\M01_IvrCallCenter\Controllers\Api\IvrCallCenterApiController::class, 'store']);
    Route::get('/modules/contacts', [\App\Modules\M02_ContactsHub\Controllers\Api\ContactsHubApiController::class, 'index']);
    Route::post('/modules/contacts', [\App\Modules\M02_ContactsHub\Controllers\Api\ContactsHubApiController::class, 'store']);
    Route::get('/modules/tasks', [\App\Modules\M03_TasksGoals\Controllers\Api\TasksGoalsApiController::class, 'index']);
    Route::post('/modules/tasks', [\App\Modules\M03_TasksGoals\Controllers\Api\TasksGoalsApiController::class, 'store']);
    Route::get('/modules/whatsapp', [\App\Modules\M04_WhatsappOps\Controllers\Api\WhatsappOpsApiController::class, 'index']);
    Route::post('/modules/whatsapp', [\App\Modules\M04_WhatsappOps\Controllers\Api\WhatsappOpsApiController::class, 'store']);
    Route::get('/modules/marketing', [\App\Modules\M05_MarketingMeta\Controllers\Api\MarketingMetaApiController::class, 'index']);
    Route::post('/modules/marketing', [\App\Modules\M05_MarketingMeta\Controllers\Api\MarketingMetaApiController::class, 'store']);
    Route::get('/modules/sales', [\App\Modules\M06_SalesCrm\Controllers\Api\SalesCrmApiController::class, 'index']);
    Route::post('/modules/sales', [\App\Modules\M06_SalesCrm\Controllers\Api\SalesCrmApiController::class, 'store']);
    Route::get('/modules/phone-control', [\App\Modules\M07_PhoneControl\Controllers\Api\PhoneControlApiController::class, 'index']);
    Route::post('/modules/phone-control', [\App\Modules\M07_PhoneControl\Controllers\Api\PhoneControlApiController::class, 'store']);
    Route::get('/modules/habits', [\App\Modules\M08_HabitsProductivity\Controllers\Api\HabitsProductivityApiController::class, 'index']);
    Route::post('/modules/habits', [\App\Modules\M08_HabitsProductivity\Controllers\Api\HabitsProductivityApiController::class, 'store']);
    Route::get('/modules/finance', [\App\Modules\M09_PersonalFinance\Controllers\Api\PersonalFinanceApiController::class, 'index']);
    Route::post('/modules/finance', [\App\Modules\M09_PersonalFinance\Controllers\Api\PersonalFinanceApiController::class, 'store']);
    Route::get('/modules/calendar', [\App\Modules\M10_SmartCalendar\Controllers\Api\SmartCalendarApiController::class, 'index']);
    Route::post('/modules/calendar', [\App\Modules\M10_SmartCalendar\Controllers\Api\SmartCalendarApiController::class, 'store']);
    Route::get('/modules/external-agents', [\App\Modules\M11_ExternalGateway\Controllers\Api\ExternalGatewayApiController::class, 'index']);
    Route::post('/modules/external-agents', [\App\Modules\M11_ExternalGateway\Controllers\Api\ExternalGatewayApiController::class, 'store']);
    Route::get('/modules/command-center', [\App\Modules\M12_CommandCenter\Controllers\Api\CommandCenterApiController::class, 'index']);
    Route::post('/modules/command-center', [\App\Modules\M12_CommandCenter\Controllers\Api\CommandCenterApiController::class, 'store']);
});
