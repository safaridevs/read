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
        Schema::create('reading_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');
            $table->unsignedInteger('pages_read')->nullable();
            $table->unsignedInteger('minutes_read')->nullable();
            $table->text('summary')->nullable();
            $table->text('characters')->nullable();
            $table->text('setting')->nullable();
            $table->text('theme')->nullable();
            $table->text('new_words')->nullable();
            $table->text('favorite_quote')->nullable();
            $table->string('mood', 32)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'log_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reading_logs');
    }
};
