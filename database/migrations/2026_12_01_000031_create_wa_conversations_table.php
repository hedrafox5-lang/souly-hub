<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('wa_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('jid', 128)->unique();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->string('title', 191)->nullable();
            $table->boolean('is_group')->default(false);
            $table->enum('auto_reply_mode', ['off', 'rules', 'ai_agent', 'hitl'])->default('off');
            $table->unsignedBigInteger('assigned_agent_id')->nullable();
            $table->unsignedInteger('unread_count')->default(0);
            $table->timestamp('last_message_at')->nullable();
            $table->foreign('contact_id')->references('id')->on('contacts')->nullOnDelete();
            $table->foreign('assigned_agent_id')->references('id')->on('ai_agents')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('wa_conversations');
        Schema::enableForeignKeyConstraints();
    }
};
