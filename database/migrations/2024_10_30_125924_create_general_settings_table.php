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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('tax')->default(15); // Stores tax as a decimal
            $table->boolean('show_multi_service_section')->default(false);
            $table->boolean('show_single_service_section')->default(false);
            $table->boolean('show_statistics_section')->default(false);
            $table->boolean('show_about_section')->default(false);
            $table->boolean('show_client_testimonials_section')->default(false);
            $table->boolean('show_review_form_section')->default(false);
            $table->boolean('show_team_section')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
