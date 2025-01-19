<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition()
    {
        return [
            'car_name' => $this->faker->randomElement(['Toyota Prius', 'Nissan Leaf', 'Chevrolet Volt', 'Honda Insight']),
            'license_plate' => strtoupper($this->faker->bothify('???-####')), // مثلاً ABC-1234
            'model_year' => $this->faker->year($max = 'now'), // سنة إنتاج السيارة
            'car_type' => $this->faker->randomElement(['Hybrid', 'Electric', 'Gasoline']),
            'owner_name' => $this->faker->name, // اسم صاحب السيارة
            'phone_number' => $this->faker->phoneNumber, // رقم الهاتف الأرضي
            'email' => $this->faker->safeEmail, // البريد الإلكتروني
            'address' => $this->faker->address, // العنوان
            'status' => $this->faker->randomElement(['قيد الإصلاح', 'جاهزة للاستلام', 'تم الاستلام']), // حالة السيارة
        ];
    }
}

