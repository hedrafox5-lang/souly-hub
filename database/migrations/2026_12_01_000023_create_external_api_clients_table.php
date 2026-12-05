<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('external_api_clients', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 191);
            $table->string('token_hash', 64);
            $table->json('scopes_json')->nullable();
            $table->unsignedInteger('rate_limit_per_min')->default(60);
            $table->string('webhook_url', 512)->nullable();
            $table->text('webhook_secret_encrypted')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('external_api_clients');
        Schema::enableForeignKeyConstraints();
    }
};
