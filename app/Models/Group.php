<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $guarded = []; // Allow mass assignment on all fields

    // Define the relationship to the services through group_services
    public function services()
    {
        return $this->belongsToMany(Service::class, 'group_services');
    }
}
