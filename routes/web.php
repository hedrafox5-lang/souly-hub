<?php
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Modules\M12_CommandCenter\Controllers\Web\CommandCenterDashboardController::class, 'index'])->name('home');

// 14 Shared Engines Dashboards (Blade + jQuery)
Route::get('/engines/e01', [\App\Engines\E01_TelephonyIvr\Controllers\Web\TelephonyIvrDashboardController::class, 'index'])->name('engines.e01');
Route::get('/engines/e02', [\App\Engines\E02_SmsFinance\Controllers\Web\SmsFinanceDashboardController::class, 'index'])->name('engines.e02');
Route::get('/engines/e03', [\App\Engines\E03_Notifications\Controllers\Web\NotificationsDashboardController::class, 'index'])->name('engines.e03');
Route::get('/engines/e04', [\App\Engines\E04_UiAutomation\Controllers\Web\UiAutomationDashboardController::class, 'index'])->name('engines.e04');
Route::get('/engines/e05', [\App\Engines\E05_EmbeddedBrowser\Controllers\Web\EmbeddedBrowserDashboardController::class, 'index'])->name('engines.e05');
Route::get('/engines/e06', [\App\Engines\E06_MediaTtsStt\Controllers\Web\MediaTtsSttDashboardController::class, 'index'])->name('engines.e06');
Route::get('/engines/e07', [\App\Engines\E07_HardwareTermux\Controllers\Web\HardwareTermuxDashboardController::class, 'index'])->name('engines.e07');
Route::get('/engines/e08', [\App\Engines\E08_Rules\Controllers\Web\RulesDashboardController::class, 'index'])->name('engines.e08');
Route::get('/engines/e09', [\App\Engines\E09_Omnichannel\Controllers\Web\OmnichannelDashboardController::class, 'index'])->name('engines.e09');
Route::get('/engines/e10', [\App\Engines\E10_AiCouncil\Controllers\Web\AiCouncilDashboardController::class, 'index'])->name('engines.e10');
Route::get('/engines/e11', [\App\Engines\E11_Scheduler\Controllers\Web\SchedulerDashboardController::class, 'index'])->name('engines.e11');
Route::get('/engines/e12', [\App\Engines\E12_WatchdogHealth\Controllers\Web\WatchdogHealthDashboardController::class, 'index'])->name('engines.e12');
Route::get('/engines/e13', [\App\Engines\E13_RelayFactory\Controllers\Web\RelayFactoryDashboardController::class, 'index'])->name('engines.e13');
Route::get('/engines/e14', [\App\Engines\E14_SecurityBackup\Controllers\Web\SecurityBackupDashboardController::class, 'index'])->name('engines.e14');

// 12 Independent Business Modules Dashboards (Blade + jQuery)
Route::get('/modules/ivr', [\App\Modules\M01_IvrCallCenter\Controllers\Web\IvrCallCenterDashboardController::class, 'index'])->name('modules.m01');
Route::get('/modules/contacts', [\App\Modules\M02_ContactsHub\Controllers\Web\ContactsHubDashboardController::class, 'index'])->name('modules.m02');
Route::get('/modules/tasks', [\App\Modules\M03_TasksGoals\Controllers\Web\TasksGoalsDashboardController::class, 'index'])->name('modules.m03');
Route::get('/modules/whatsapp', [\App\Modules\M04_WhatsappOps\Controllers\Web\WhatsappOpsDashboardController::class, 'index'])->name('modules.m04');
Route::get('/modules/marketing', [\App\Modules\M05_MarketingMeta\Controllers\Web\MarketingMetaDashboardController::class, 'index'])->name('modules.m05');
Route::get('/modules/sales', [\App\Modules\M06_SalesCrm\Controllers\Web\SalesCrmDashboardController::class, 'index'])->name('modules.m06');
Route::get('/modules/phone-control', [\App\Modules\M07_PhoneControl\Controllers\Web\PhoneControlDashboardController::class, 'index'])->name('modules.m07');
Route::get('/modules/habits', [\App\Modules\M08_HabitsProductivity\Controllers\Web\HabitsProductivityDashboardController::class, 'index'])->name('modules.m08');
Route::get('/modules/finance', [\App\Modules\M09_PersonalFinance\Controllers\Web\PersonalFinanceDashboardController::class, 'index'])->name('modules.m09');
Route::get('/modules/calendar', [\App\Modules\M10_SmartCalendar\Controllers\Web\SmartCalendarDashboardController::class, 'index'])->name('modules.m10');
Route::get('/modules/external-agents', [\App\Modules\M11_ExternalGateway\Controllers\Web\ExternalGatewayDashboardController::class, 'index'])->name('modules.m11');
Route::get('/modules/command-center', [\App\Modules\M12_CommandCenter\Controllers\Web\CommandCenterDashboardController::class, 'index'])->name('modules.m12');
