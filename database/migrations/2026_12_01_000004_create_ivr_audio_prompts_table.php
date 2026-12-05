<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('ivr_audio_prompts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191);
            $table->enum('type', ['uploaded_audio', 'tts_text']);
            $table->string('file_path', 512)->nullable();
            $table->text('tts_text')->nullable();
            $table->string('tts_lang', 16)->default('ar-EG');
            $table->unsignedInteger('duration_sec')->default(0);
            $table->string('hash', 64)->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ivr_audio_prompts');
        Schema::enableForeignKeyConstraints();
    }
};
