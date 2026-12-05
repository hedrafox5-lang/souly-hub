<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('ivr_nodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ivr_tree_id');
            $table->unsignedBigInteger('parent_node_id')->nullable();
            $table->string('dtmf_key', 4);
            $table->string('title', 191);
            $table->unsignedBigInteger('prompt_id')->nullable();
            $table->enum('action_type', ['submenu', 'play_audio', 'ai_agent_api', 'forward_number', 'send_whatsapp', 'voicemail', 'hangup']);
            $table->json('action_payload_json')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedSmallInteger('timeout_seconds')->default(10);
            $table->unsignedTinyInteger('max_retries')->default(3);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->foreign('ivr_tree_id')->references('id')->on('ivr_trees')->cascadeOnDelete();
            $table->foreign('parent_node_id')->references('id')->on('ivr_nodes')->nullOnDelete();
            $table->foreign('prompt_id')->references('id')->on('ivr_audio_prompts')->nullOnDelete();
            $table->foreign('department_id')->references('id')->on('ivr_departments')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ivr_nodes');
        Schema::enableForeignKeyConstraints();
    }
};
