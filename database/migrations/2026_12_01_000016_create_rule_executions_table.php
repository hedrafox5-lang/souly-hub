<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('rule_executions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rule_id');
            $table->json('event_payload_json')->nullable();
            $table->boolean('matched')->default(false);
            $table->unsignedBigInteger('hitl_approval_id')->nullable();
            $table->json('actions_result_json')->nullable();
            $table->enum('status', ['success', 'partial', 'failed', 'awaiting_hitl']);
            $table->unsignedInteger('duration_ms')->default(0);
            $table->timestamp('executed_at');
            $table->timestamps();
            $table->foreign('rule_id')->references('id')->on('automation_rules')->cascadeOnDelete();
            $table->foreign('hitl_approval_id')->references('id')->on('hitl_approvals')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('rule_executions');
        Schema::enableForeignKeyConstraints();
    }
};
