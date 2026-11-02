<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_request_id')->constrained('recommendation_requests')->onDelete('cascade');
            $table->string('tier'); // hemat, rekomendasi, premium
            $table->unsignedTinyInteger('rank')->default(1);
            $table->unsignedBigInteger('total_price');
            $table->bigInteger('remaining_budget')->default(0);
            $table->decimal('score', 5, 2)->default(100.00);
            $table->text('llm_explanation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};

