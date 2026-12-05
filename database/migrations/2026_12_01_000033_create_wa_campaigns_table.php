<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('wa_campaigns', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('name', 191);
            $table->text('template_text');
            $table->json('target_filter_json')->nullable();
            $table->unsignedInteger('daily_limit')->default(50);
            $table->unsignedInteger('delay_min_sec')->default(15);
            $table->unsignedInteger('delay_max_sec')->default(45);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('replied_count')->default(0);
            $table->string('status', 32)->default('draft');
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('wa_campaigns');
        Schema::enableForeignKeyConstraints();
    }
};
