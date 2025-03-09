<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['service_name', 'price', 'description', 'status'];

    // Define the relationship to the cars
    public function cars(): BelongsToMany
    {
        return $this->belongsToMany(Car::class);
    }

    // Define the relationship to groups through group_services
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_services');
    }

    public function visits()
    {
        return $this->belongsToMany(CarVisit::class, 'visit_services')->withPivot('price');
    }
}
