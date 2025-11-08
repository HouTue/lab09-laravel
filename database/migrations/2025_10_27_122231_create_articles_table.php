<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            // Liên kết người tạo (bài 5 - Policy)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Các trường nội dung chính (bài 1, 2)
            $table->string('title');               // tiêu đề
            $table->text('body');                  // nội dung bài viết
            $table->string('image_path')->nullable(); // ảnh minh hoạ (bài 2)
            $table->string('tags')->nullable();    // trường phụ (nếu có)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
