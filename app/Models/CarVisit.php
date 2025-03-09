<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarVisit extends Model
{
    use HasFactory;

    protected $fillable = ['car_id', 'total_price', 'discount', 'tax', 'mileage', 'status', 'visit_date', 'notes'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'visit_services')->withPivot('price');
    }
}
