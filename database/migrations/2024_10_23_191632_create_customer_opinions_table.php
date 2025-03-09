<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_opinions', function (Blueprint $table) {
            $table->id();
            $table->string('username'); // Customer's name
            $table->string('job'); // Job title
            $table->text('experience'); // Feedback text
            $table->unsignedTinyInteger('rating')->default(5); // Rating from 1 to 5
            $table->boolean('is_enabled')->default(false); // Default disabled
            $table->boolean('is_read')->default(false); // الرأي غير مقروء افتراضيًا

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_opinions');
    }
};