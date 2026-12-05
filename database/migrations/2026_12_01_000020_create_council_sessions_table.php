<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('council_sessions', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('topic', 255);
            $table->enum('mode', ['single', 'parallel_all'])->default('parallel_all');
            $table->json('assigned_accounts_json');
            $table->enum('status', ['pending', 'running', 'completed', 'failed'])->default('pending');
            $table->longText('synthesis_summary')->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('council_sessions');
        Schema::enableForeignKeyConstraints();
    }
};
