<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('full_name', 191);
            $table->string('nickname', 128)->nullable();
            $table->string('company', 191)->nullable();
            $table->string('job_title', 128)->nullable();
            $table->enum('category', ['vip', 'client', 'lead', 'partner', 'family', 'vendor', 'other'])->default('other');
            $table->string('primary_phone', 32)->nullable();
            $table->string('email', 191)->nullable();
            $table->unsignedTinyInteger('completeness_score')->default(0);
            $table->json('tags_json')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_interaction_at')->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contacts');
        Schema::enableForeignKeyConstraints();
    }
};
