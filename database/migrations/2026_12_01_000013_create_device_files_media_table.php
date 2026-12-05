<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('device_files_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('device_id');
            $table->string('remote_path', 512);
            $table->string('cloud_path', 512)->nullable();
            $table->string('mime_type', 128);
            $table->unsignedInteger('size_kb')->default(0);
            $table->string('source_engine', 32);
            $table->string('checksum_sha256', 64)->nullable();
            $table->timestamps();
            $table->foreign('device_id')->references('id')->on('mobile_devices')->cascadeOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('device_files_media');
        Schema::enableForeignKeyConstraints();
    }
};
