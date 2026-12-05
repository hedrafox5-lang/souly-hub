<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('hitl_approvals', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->enum('source_type', ['rule', 'agent', 'captcha', 'ivr', 'social']);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('title', 191);
            $table->text('summary')->nullable();
            $table->json('payload_json')->nullable();
            $table->string('screenshot_path', 512)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending');
            $table->text('decision_note')->nullable();
            $table->unsignedBigInteger('decided_by')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
            $table->foreign('decided_by')->references('id')->on('users')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('hitl_approvals');
        Schema::enableForeignKeyConstraints();
    }
};
