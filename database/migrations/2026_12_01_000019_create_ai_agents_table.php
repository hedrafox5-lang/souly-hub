<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('ai_agents', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('code', 64)->unique();
            $table->string('name', 191);
            $table->string('role', 128);
            $table->longText('system_prompt');
            $table->string('model_provider', 64)->default('gemini-1.5-flash');
            $table->json('allowed_engines_json')->nullable();
            $table->json('allowed_modules_json')->nullable();
            $table->string('api_endpoint_override', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ai_agents');
        Schema::enableForeignKeyConstraints();
    }
};
