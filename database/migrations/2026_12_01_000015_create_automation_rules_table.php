<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->string('trigger_engine', 32);
            $table->string('trigger_event', 64);
            $table->json('conditions_json')->nullable();
            $table->json('actions_json');
            $table->json('else_actions_json')->nullable();
            $table->boolean('requires_hitl')->default(false);
            $table->unsignedInteger('cooldown_seconds')->default(0);
            $table->unsignedTinyInteger('priority')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_triggered_at')->nullable();
            $table->unsignedInteger('run_count')->default(0);
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('automation_rules');
        Schema::enableForeignKeyConstraints();
    }
};
