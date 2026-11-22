<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rag_documents', function (Blueprint $table) {
            $table->id();
            $table->string('source_type', 50)->index();
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->string('title', 255);
            $table->text('content');
            $table->json('metadata')->nullable();
            $table->string('content_hash', 64)->index();
            $table->longText('embedding')->nullable();
            $table->string('embedding_model', 100)->nullable();
            $table->unsignedInteger('embedding_dimensions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rag_documents');
    }
};
