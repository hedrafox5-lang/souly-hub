<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('relay_factory_locks', function (Blueprint $table) {
            $table->id();
            $table->string('lock_key', 191)->unique();
            $table->string('active_account', 191);
            $table->integer('relay_order')->default(1);
            $table->enum('status', ['free', 'locked', 'cooldown'])->default('free');
            $table->string('current_phase', 64)->nullable();
            $table->string('current_task_id', 128)->nullable();
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->timestamp('lock_expires_at')->nullable();
            $table->timestamp('cooldown_until')->nullable();
            $table->string('last_git_commit', 64)->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('relay_factory_locks');
        Schema::enableForeignKeyConstraints();
    }
};
