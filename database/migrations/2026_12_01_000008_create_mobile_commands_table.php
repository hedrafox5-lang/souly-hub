<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('mobile_commands', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('device_id');
            $table->string('engine_code', 16);
            $table->string('module_code', 16);
            $table->enum('requested_by_type', ['user', 'rule', 'agent', 'external_api']);
            $table->unsignedBigInteger('requested_by_id')->nullable();
            $table->string('action', 128);
            $table->json('payload_json')->nullable();
            $table->unsignedTinyInteger('priority')->default(5);
            $table->enum('status', ['queued', 'dispatched', 'running', 'done', 'failed', 'timeout'])->default('queued');
            $table->json('result_json')->nullable();
            $table->string('screenshot_path', 512)->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('mobile_commands');
        Schema::enableForeignKeyConstraints();
    }
};
