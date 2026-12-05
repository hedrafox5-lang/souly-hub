<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('journals_and_app_usage', function (Blueprint $table) {
            $table->id();
            $table->enum('entry_type', ['journal_text', 'journal_voice', 'app_usage_daily']);
            $table->string('title', 191)->nullable();
            $table->longText('content')->nullable();
            $table->string('audio_path', 512)->nullable();
            $table->json('usage_json')->nullable();
            $table->date('recorded_date');
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('journals_and_app_usage');
        Schema::enableForeignKeyConstraints();
    }
};
