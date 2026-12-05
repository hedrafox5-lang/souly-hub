<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('contact_memories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contact_id');
            $table->enum('memory_type', ['preference', 'commitment', 'fact', 'warning', 'opportunity']);
            $table->text('content');
            $table->decimal('confidence_score', 3, 2)->default(1.00);
            $table->timestamp('due_at')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->foreign('contact_id')->references('id')->on('contacts')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contact_memories');
        Schema::enableForeignKeyConstraints();
    }
};
