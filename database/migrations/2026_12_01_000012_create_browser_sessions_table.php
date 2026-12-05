<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('browser_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('device_id');
            $table->string('name', 191);
            $table->string('domain', 191);
            $table->longText('cookies_encrypted')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->enum('status', ['active', 'expired', 'locked'])->default('active');
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('browser_sessions');
        Schema::enableForeignKeyConstraints();
    }
};
