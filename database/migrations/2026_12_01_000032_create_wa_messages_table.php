<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('wa_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conversation_id');
            $table->string('wa_message_id', 128)->unique();
            $table->enum('direction', ['in', 'out']);
            $table->string('sender_name', 128)->nullable();
            $table->longText('body')->nullable();
            $table->string('media_path', 512)->nullable();
            $table->text('message_type')->default('text');
            $table->string('delivery_status', 32)->default('received');
            $table->timestamp('sent_at');
            $table->foreign('conversation_id')->references('id')->on('wa_conversations')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('wa_messages');
        Schema::enableForeignKeyConstraints();
    }
};
