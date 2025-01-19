<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupService extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'group_id']; // Fillable attributes

    // Define the relationship to Group
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Define the relationship to Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
