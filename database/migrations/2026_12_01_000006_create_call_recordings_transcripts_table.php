<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('call_recordings_transcripts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('call_session_id');
            $table->string('storage_path', 512);
            $table->unsignedInteger('file_size_kb')->default(0);
            $table->unsignedInteger('duration_sec')->default(0);
            $table->longText('transcript_text')->nullable();
            $table->text('ai_summary')->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative', 'urgent'])->default('neutral');
            $table->json('extracted_tasks_json')->nullable();
            $table->enum('transcription_status', ['pending', 'done', 'failed'])->default('pending');
            $table->timestamps();
            $table->foreign('call_session_id')->references('id')->on('call_sessions')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('call_recordings_transcripts');
        Schema::enableForeignKeyConstraints();
    }
};
