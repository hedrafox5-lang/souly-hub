<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('ivr_trees', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->json('schedule_json')->nullable();
            $table->boolean('vip_bypass_enabled')->default(false);
            $table->enum('fallback_action', ['voicemail', 'forward', 'hangup', 'ai_agent'])->default('ai_agent');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ivr_trees');
        Schema::enableForeignKeyConstraints();
    }
};
