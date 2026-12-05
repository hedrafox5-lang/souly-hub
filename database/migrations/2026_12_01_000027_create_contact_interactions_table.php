<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('contact_interactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id');
            $table->enum('channel', ['call', 'ivr', 'whatsapp', 'sms', 'email', 'social', 'meeting']);
            $table->enum('direction', ['in', 'out']);
            $table->string('source_table', 64)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->text('summary')->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative', 'urgent'])->default('neutral');
            $table->timestamp('occurred_at');
            $table->foreign('contact_id')->references('id')->on('contacts')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contact_interactions');
        Schema::enableForeignKeyConstraints();
    }
};
