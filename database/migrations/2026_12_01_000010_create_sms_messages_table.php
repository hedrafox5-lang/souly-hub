<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('device_id');
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->enum('direction', ['in', 'out']);
            $table->string('phone_number', 32);
            $table->text('body');
            $table->boolean('is_otp')->default(false);
            $table->string('otp_code', 16)->nullable();
            $table->string('otp_routed_to', 191)->nullable();
            $table->boolean('is_financial')->default(false);
            $table->json('parsed_finance_json')->nullable();
            $table->timestamp('received_at');
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
            $table->foreign('contact_id')->references('id')->on('contacts')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('sms_messages');
        Schema::enableForeignKeyConstraints();
    }
};
