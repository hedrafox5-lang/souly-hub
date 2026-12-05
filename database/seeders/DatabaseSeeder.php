<?php
namespace Database\Seeders;

use App\Models\AiAgent;
use App\Models\CapabilityHealthStatus;
use App\Models\IvrDepartment;
use App\Models\IvrNode;
use App\Models\IvrTree;
use App\Models\MobileDevice;
use App\Models\RelayFactoryLock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $engines = [
            ['E01', 'محرك الاتصالات والـ IVR', 'apk'],
            ['E02', 'محرك SMS والـ OTP والمالي', 'apk'],
            ['E03', 'محرك الإشعارات والمحذوفات', 'apk'],
            ['E04', 'محرك أتمتة الواجهات والماكرو وOCR', 'apk'],
            ['E05', 'محرك التصفح المؤتمت المدمج', 'apk'],
            ['E06', 'محرك الصوت والملفات والحافظة', 'apk'],
            ['E07', 'محرك العتاد والموقع وTermux', 'termux'],
            ['E08', 'محرك القواعد الشامل IF/THEN/ELSE', 'cloud'],
            ['E09', 'محرك التواصل متعدد القنوات', 'termux'],
            ['E10', 'محرك الوكلاء والمجلس الخماسي', 'cloud'],
            ['E11', 'محرك الجدولة والطوابير', 'cloud'],
            ['E12', 'محرك المراقبة والتشخيص', 'apk'],
            ['E13', 'محرك المصنع الذاتي والـ Relay', 'termux'],
            ['E14', 'محرك الأمان والتدقيق والنسخ الاحتياطي', 'cloud'],
        ];
        foreach ($engines as [$code, $name, $binding]) {
            CapabilityHealthStatus::updateOrCreate(
                ['code' => $code],
                ['scope_type' => 'engine', 'name' => $name, 'binding_type' => $binding, 'status' => 'online', 'latency_ms' => 18, 'last_ping_at' => now(), 'is_enabled' => true]
            );
        }

        $modules = [
            ['M01', 'الكول سنتر والرد الآلي الذكي (IVR)', 'apk'],
            ['M02', 'جهات الاتصال الذكية (ContactsHub 360°)', 'cloud'],
            ['M03', 'المهام والأهداف ومقاييس النجاح', 'cloud'],
            ['M04', 'عمليات الواتساب وSouly Chat', 'termux'],
            ['M05', 'التسويق وإعلانات ميتا والسوشيال', 'cloud'],
            ['M06', 'المبيعات وخط الأنابيب والمنتجات', 'cloud'],
            ['M07', 'التحكم الشامل بالهاتف (MaaS)', 'apk'],
            ['M08', 'العادات والروتين والمذكرات', 'apk'],
            ['M09', 'المالية الشخصية والتدفق النقدي', 'apk'],
            ['M10', 'التقويم والمواعيد والتذكيرات', 'apk'],
            ['M11', 'بوابة الوكلاء والأنظمة الخارجية', 'cloud'],
            ['M12', 'غرفة القيادة والمصنع الذاتي', 'cloud'],
        ];
        foreach ($modules as [$code, $name, $binding]) {
            CapabilityHealthStatus::updateOrCreate(
                ['code' => $code],
                ['scope_type' => 'module', 'name' => $name, 'binding_type' => $binding, 'status' => 'online', 'latency_ms' => 14, 'last_ping_at' => now(), 'is_enabled' => true]
            );
        }

        MobileDevice::firstOrCreate(
            ['model' => 'OPPO A5s'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'OPPO A5s (Hedra)',
                'android_version' => '8.1.0',
                'api_level' => 27,
                'api_token_hash' => hash('sha256', 'souly-hands-default'),
                'battery_pct' => 85,
                'is_charging' => false,
                'ram_free_mb' => 1200,
                'storage_free_mb' => 8000,
                'status' => 'online',
                'last_heartbeat_at' => now(),
            ]
        );

        $tree = IvrTree::firstOrCreate(
            ['name' => 'الشجرة الرئيسية لمنظومة سولي'],
            ['uuid' => (string) Str::uuid(), 'is_default' => true, 'vip_bypass_enabled' => true, 'fallback_action' => 'ai_agent', 'status' => 'active']
        );
        $salesDept = IvrDepartment::firstOrCreate(['code' => 'SALES'], ['name' => 'المبيعات', 'is_active' => true]);
        $supportDept = IvrDepartment::firstOrCreate(['code' => 'SUPPORT'], ['name' => 'الدعم الفني', 'is_active' => true]);

        IvrNode::firstOrCreate(
            ['ivr_tree_id' => $tree->id, 'dtmf_key' => 'root'],
            ['title' => 'مرحباً بك في منظومة سولي، اضغط 1 للمبيعات أو 2 للدعم الفني أو 0 للتحدث مع هدرا', 'action_type' => 'submenu', 'timeout_seconds' => 10, 'max_retries' => 3]
        );
        IvrNode::firstOrCreate(
            ['ivr_tree_id' => $tree->id, 'dtmf_key' => '1'],
            ['title' => 'قسم المبيعات الذكي', 'action_type' => 'ai_agent_api', 'department_id' => $salesDept->id]
        );
        IvrNode::firstOrCreate(
            ['ivr_tree_id' => $tree->id, 'dtmf_key' => '2'],
            ['title' => 'قسم الدعم الفني', 'action_type' => 'ai_agent_api', 'department_id' => $supportDept->id]
        );

        foreach ([
            ['ACC1_MANAGER', 'حساب 1 — المدير العام', 'manager', 'gemini-2.5-pro'],
            ['ACC2_EXECUTOR', 'حساب 2 — المنفذ الأول', 'executor', 'gemini-2.5-flash'],
            ['ACC3_STANDBY', 'حساب 3 — المنفذ الاحتياطي', 'standby', 'gemini-2.5-flash'],
            ['IVR_AGENT', 'وكيل الكول سنتر والرد الآلي', 'ivr_support', 'gemini-2.5-flash'],
            ['SALES_AGENT', 'وكيل المبيعات وContactsHub', 'sales', 'gemini-2.5-pro'],
        ] as [$code, $name, $role, $provider]) {
            AiAgent::firstOrCreate(
                ['code' => $code],
                ['uuid' => (string) Str::uuid(), 'name' => $name, 'role' => $role, 'system_prompt' => "You are $name for Souly Hub.", 'model_provider' => $provider, 'is_active' => true]
            );
        }

        RelayFactoryLock::firstOrCreate(
            ['lock_key' => 'SOULY_HUB_MAIN'],
            ['active_account' => 'hedrafox5@gmail.com', 'relay_order' => 2, 'status' => 'free', 'current_phase' => 'Live on MassiveGRID', 'last_heartbeat_at' => now()]
        );
    }
}
