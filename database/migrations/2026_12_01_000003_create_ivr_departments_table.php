<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('ivr_departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('code', 64)->unique();
            $table->unsignedBigInteger('assigned_ai_agent_id')->nullable();
            $table->string('forward_phone_number', 32)->nullable();
            $table->json('working_hours_json')->nullable();
            $table->string('auto_whatsapp_template', 191)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->foreign('assigned_ai_agent_id')->references('id')->on('ai_agents')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ivr_departments');
        Schema::enableForeignKeyConstraints();
    }
};
