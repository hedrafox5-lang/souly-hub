<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('capability_health_statuses', function (Blueprint $table) {
            $table->id();
            $table->enum('scope_type', ['engine', 'module', 'capability']);
            $table->string('code', 64)->unique();
            $table->string('name', 191);
            $table->enum('binding_type', ['apk', 'termux', 'cloud']);
            $table->enum('status', ['online', 'degraded', 'offline', 'disabled'])->default('offline');
            $table->unsignedInteger('latency_ms')->default(0);
            $table->timestamp('last_ping_at')->nullable();
            $table->text('last_error')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('capability_health_statuses');
        Schema::enableForeignKeyConstraints();
    }
};
