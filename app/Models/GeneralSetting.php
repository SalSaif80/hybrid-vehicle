<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;

    protected $fillable = ['location_link', 'location_text', 'tax', 'tax_number', 'phone_number', 'email', 'show_multi_service_section', 'show_single_service_section', 'show_statistics_section', 'show_about_section', 'show_client_testimonials_section', 'show_review_form_section', 'show_team_section', 'whatsapp_link', 'snapchat_link', 'tiktok_link', 'instagram_link', 'youtube_link', 'facebook_link', 'show_price_multi_service_section', 'show_price_single_service_section','show_media_section'];
}
