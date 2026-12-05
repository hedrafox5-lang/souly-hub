<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('master_goals_kpis', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('title', 191);
            $table->string('source', 128)->nullable();
            $table->string('target_metric', 128);
            $table->decimal('current_progress_pct', 5, 2)->default(0.00);
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending');
            $table->text('verification_evidence')->nullable();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('master_goals_kpis');
        Schema::enableForeignKeyConstraints();
    }
};
