<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('social_posts_queue', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->enum('platform', ['facebook', 'instagram']);
            $table->enum('post_type', ['post', 'story', 'reel'])->default('post');
            $table->text('caption')->nullable();
            $table->json('media_paths_json')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('status', 32)->default('draft');
            $table->json('metrics_json')->nullable();
        });
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('social_posts_queue');
        Schema::enableForeignKeyConstraints();
    }
};
