<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;

    protected $fillable = ['tax', 'show_multi_service_section', 'show_single_service_section', 'show_statistics_section', 'show_about_section', 'show_client_testimonials_section', 'show_review_form_section', 'show_team_section'];
}
