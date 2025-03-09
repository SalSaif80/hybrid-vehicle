<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['car_name', 'license_plate', 'model_year', 'car_type_id', 'owner_name', 'phone_number', 'email'];

    // protected $fillable = ['car_name', 'license_plate', 'model_year', 'car_type_id', 'owner_name', 'phone_number', 'email', 'address', 'status', 'total_price', 'discount', 'tax', 'mileage'];

    /**
     * The roles that belong to the Car
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function invoice()
    {
        return $this->belongsTo(invoice::class);
    }

    public function carType()
    {
        return $this->belongsTo(CarType::class);
    }

    public function visits()
    {
        return $this->hasMany(CarVisit::class);
    }
}
