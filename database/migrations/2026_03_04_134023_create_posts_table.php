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
        Schema::create('posts', function (Blueprint $table) {

            $table->id();

            // العلاقة مع المستخدم
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // العلاقة مع الكاتيجوري
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // عنوان المقال
            $table->string('title');

            // رابط SEO
            $table->string('slug')->unique();

            // محتوى المقال
            $table->longText('body');

            // صورة المقال
            $table->string('featured_image')->nullable();

            // حالة المقال
            $table->enum('status', ['draft', 'published'])
                  ->default('draft');

            $table->timestamps();

            // للحذف الناعم
            $table->softDeletes();

            // Index لتحسين البحث
            $table->index('status');
            $table->index('category_id');
            $table->index('user_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};