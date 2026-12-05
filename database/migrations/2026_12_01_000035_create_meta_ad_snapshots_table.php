<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('meta_ad_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_name', 191);
            $table->string('ad_account_name', 191);
            $table->decimal('spend', 10, 2)->default(0.00);
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedInteger('messages_started')->default(0);
            $table->decimal('cpl', 8, 2)->default(0.00);
            $table->enum('ai_verdict', ['scale', 'hold', 'pause'])->default('hold');
            $table->text('ai_recommendation')->nullable();
            $table->timestamp('captured_at');
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('meta_ad_snapshots');
        Schema::enableForeignKeyConstraints();
    }
};
