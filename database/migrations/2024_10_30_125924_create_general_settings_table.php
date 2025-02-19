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
            $table->string('tax')->default(15);
            $table->string('location_link')->nullable()->default('https://maps.app.goo.gl/rX2xBzGBWf9KnzDt9');
            $table->string('location_text')->nullable()->default('طريق الملك عبد الله, الرياض, المملكة العربية السعودية');
            $table->string('tax_number')->nullable()->default('');
            $table->string('phone_number')->nullable()->default('966582000406');
            $table->string('email')->nullable()->default('');
            $table->string('whatsapp_link')->nullable()->default('https://api.whatsapp.com/message/KIWGYXDIHMMLE1?autoload=1&app_absent=0');
            $table->string('snapchat_link')->nullable()->default('https://www.snapchat.com/add/hybrid.vehicle?share_id=cP9EVa55Yes&locale=ar-AA');
            $table->string('tiktok_link')->nullable()->default('https://www.tiktok.com/@hybrid.vehicle?lang=ar');
            $table->string('instagram_link')->nullable()->default('https://www.instagram.com/hybrid.vehicle/');
            $table->string('youtube_link')->nullable()->default('https://www.youtube.com/@ev_carhybird9545');
            $table->string('facebook_link')->nullable()->default('https://www.facebook.com/profile.php?id=61550248868491');
            $table->boolean('show_price_multi_service_section')->default(true);
            $table->boolean('show_price_single_service_section')->default(true);
            $table->boolean('show_multi_service_section')->default(true);
            $table->boolean('show_single_service_section')->default(true);
            $table->boolean('show_media_section')->default(true);
            $table->boolean('show_statistics_section')->default(true);
            $table->boolean('show_about_section')->default(true);
            $table->boolean('show_client_testimonials_section')->default(true);
            $table->boolean('show_review_form_section')->default(true);
            $table->boolean('show_team_section')->default(true);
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
