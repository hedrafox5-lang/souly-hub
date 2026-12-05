<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('sales_deals', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->unsignedBigInteger('contact_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('title', 191);
            $table->enum('stage', ['lead', 'qualified', 'proposal', 'negotiation', 'won', 'lost'])->default('lead');
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->string('currency', 3)->default('USD');
            $table->timestamp('next_followup_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->foreign('contact_id')->references('id')->on('contacts')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products_services')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('sales_deals');
        Schema::enableForeignKeyConstraints();
    }
};
