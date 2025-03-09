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
        Schema::create('car_visits', function (Blueprint $table) {
            // $table->id();
            // $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            // $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            // $table->foreignId('group_id')->nullable()->constrained()->nullOnDelete();

            // $table->integer('mileage')->nullable();
            // $table->timestamps();

            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('total_price');
            $table->string('discount')->nullable();
            $table->string('tax');
            $table->integer('mileage')->nullable();
            $table->string('status')->default(0);
            $table->dateTime('visit_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_visits');
    }
};
