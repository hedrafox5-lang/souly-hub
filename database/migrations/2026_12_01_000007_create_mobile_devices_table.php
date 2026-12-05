<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('mobile_devices', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 191);
            $table->string('model', 128);
            $table->string('android_version', 32);
            $table->unsignedInteger('api_level')->default(27);
            $table->string('api_token_hash', 64);
            $table->unsignedTinyInteger('battery_pct')->default(0);
            $table->boolean('is_charging')->default(false);
            $table->unsignedInteger('ram_free_mb')->default(0);
            $table->unsignedInteger('storage_free_mb')->default(0);
            $table->string('wifi_ssid', 128)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->enum('status', ['online', 'degraded', 'offline'])->default('offline');
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('mobile_devices');
        Schema::enableForeignKeyConstraints();
    }
};
