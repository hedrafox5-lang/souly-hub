<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('finance_transactions', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('sms_message_id')->nullable();
            $table->enum('type', ['income', 'expense', 'transfer', 'debt']);
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->string('currency', 3)->default('EGP');
            $table->string('category', 64);
            $table->string('counterparty', 128)->nullable();
            $table->string('wallet_or_bank', 64)->nullable();
            $table->decimal('balance_after', 12, 2)->nullable();
            $table->timestamp('occurred_at');
            $table->foreign('sms_message_id')->references('id')->on('sms_messages')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('finance_transactions');
        Schema::enableForeignKeyConstraints();
    }
};
