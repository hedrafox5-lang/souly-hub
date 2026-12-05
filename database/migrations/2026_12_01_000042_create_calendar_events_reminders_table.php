<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('calendar_events_reminders', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->string('title', 191);
            $table->enum('event_type', ['meeting', 'alarm', 'timer', 'location_reminder']);
            $table->timestamp('start_at');
            $table->timestamp('end_at')->nullable();
            $table->unsignedBigInteger('geofence_id')->nullable();
            $table->boolean('notify_contact_via_wa')->default(false);
            $table->string('status', 32)->default('scheduled');
            $table->foreign('contact_id')->references('id')->on('contacts')->nullOnDelete();
            $table->foreign('geofence_id')->references('id')->on('geofences')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('calendar_events_reminders');
        Schema::enableForeignKeyConstraints();
    }
};
