<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('captured_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('device_id');
            $table->string('package_name', 191);
            $table->string('app_name', 128)->nullable();
            $table->string('title', 255)->nullable();
            $table->text('body')->nullable();
            $table->boolean('is_deleted_by_sender')->default(false);
            $table->boolean('can_remote_reply')->default(false);
            $table->string('notification_key', 255)->nullable();
            $table->json('actions_json')->nullable();
            $table->boolean('rule_processed')->default(false);
            $table->timestamp('captured_at');
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('captured_notifications');
        Schema::enableForeignKeyConstraints();
    }
};
