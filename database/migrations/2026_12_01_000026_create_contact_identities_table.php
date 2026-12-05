<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('contact_identities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id');
            $table->enum('channel', ['phone', 'whatsapp', 'facebook', 'instagram', 'email', 'linkedin']);
            $table->string('identifier_value', 191);
            $table->boolean('is_primary')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->foreign('contact_id')->references('id')->on('contacts')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contact_identities');
        Schema::enableForeignKeyConstraints();
    }
};
