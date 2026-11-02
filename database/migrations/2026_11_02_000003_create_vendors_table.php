<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable(); // String alias for UI/legacy
            $table->string('city');
            $table->decimal('rating', 3, 2)->default(5.0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedBigInteger('starting_price');
            $table->string('price_range')->nullable();
            $table->string('capacity')->nullable();
            $table->string('badge')->nullable();
            $table->text('description')->nullable();
            $table->string('address')->nullable();
            $table->string('image_url');
            $table->json('gallery')->nullable();
            $table->json('themes')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('active'); // pending, active, suspended
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};

