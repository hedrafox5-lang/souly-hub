<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('relay_factory_runs', function (Blueprint $table) {
            $table->id();
            $table->string('task_code', 64);
            $table->string('assigned_worker_account', 191);
            $table->string('branch_name', 128);
            $table->string('pr_or_commit_sha', 64);
            $table->json('test_results_json')->nullable();
            $table->enum('qa_status', ['pending_qa', 'approved_deployed', 'rejected'])->default('pending_qa');
            $table->text('qa_notes')->nullable();
            $table->string('deployed_by', 191)->default('hedra.adel@gmail.com');
            $table->timestamp('deployed_at')->nullable();
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('relay_factory_runs');
        Schema::enableForeignKeyConstraints();
    }
};
