<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('goal_kpi_id')->nullable();
            $table->unsignedBigInteger('parent_task_id')->nullable();
            $table->string('code', 64)->nullable();
            $table->string('phase', 64)->nullable();
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->enum('owner_type', ['hedra', 'souly', 'account_2', 'account_3', 'agent']);
            $table->string('owner_name', 128)->nullable();
            $table->unsignedTinyInteger('priority')->default(5);
            $table->enum('status', ['todo', 'in_progress', 'qa_review', 'done', 'blocked'])->default('todo');
            $table->json('depends_on_json')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->longText('submitted_output')->nullable();
            $table->json('comments_json')->nullable();
            $table->foreign('goal_kpi_id')->references('id')->on('master_goals_kpis')->nullOnDelete();
            $table->foreign('parent_task_id')->references('id')->on('tasks')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('tasks');
        Schema::enableForeignKeyConstraints();
    }
};
