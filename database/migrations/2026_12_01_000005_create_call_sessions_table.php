<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('call_sessions', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('device_id');
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->enum('direction', ['inbound', 'outbound']);
            $table->string('phone_number', 32);
            $table->enum('status', ['ringing', 'answered_ivr', 'answered_human', 'ai_handling', 'forwarded', 'missed', 'ended']);
            $table->unsignedBigInteger('ivr_tree_id')->nullable();
            $table->unsignedBigInteger('current_node_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->json('dtmf_path_json')->nullable();
            $table->enum('audio_mode', ['speakerphone', 'loopback'])->default('speakerphone');
            $table->timestamp('started_at');
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('duration_sec')->default(0);
            $table->boolean('missed_recovery_sent')->default(false);
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
            $table->foreign('contact_id')->references('id')->on('contacts')->nullOnDelete();
            $table->foreign('ivr_tree_id')->references('id')->on('ivr_trees')->nullOnDelete();
            $table->foreign('current_node_id')->references('id')->on('ivr_nodes')->nullOnDelete();
            $table->foreign('department_id')->references('id')->on('ivr_departments')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('call_sessions');
        Schema::enableForeignKeyConstraints();
    }
};
