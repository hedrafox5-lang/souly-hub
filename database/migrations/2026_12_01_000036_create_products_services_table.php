<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('products_services', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('sku', 64)->unique();
            $table->string('name', 191);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('currency', 3)->default('USD');
            $table->string('payment_link', 512)->nullable();
            $table->boolean('is_active')->default(true);
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('products_services');
        Schema::enableForeignKeyConstraints();
    }
};
