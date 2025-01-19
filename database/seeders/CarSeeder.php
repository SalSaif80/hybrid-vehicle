<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;
use App\Models\Service;
use Faker\Factory as Faker;

class CarSeeder extends Seeder
{
    private function generateArabicLetters($length = 3)
    {
        $arabicLetters = ['ا', 'ب', 'ت', 'ج', 'ح', 'د', 'ر', 'س', 'ص', 'ط', 'ع', 'ق', 'ك', 'ل', 'م', 'ن', 'ه', 'ي'];
        $randomLetters = [];

        for ($i = 0; $i < $length; $i++) {
            $randomLetters[] = $arabicLetters[array_rand($arabicLetters)];
        }

        return implode(' ', $randomLetters); // Join letters with a space
    }

    private function generateSaudiPhoneNumber()
    {
        $prefixes = ['050', '053', '054', '055', '056', '057', '058', '059']; // Common Saudi mobile prefixes
        $prefix = $prefixes[array_rand($prefixes)];
        $number = $prefix . rand(1000000, 9999999); // Generate 7 random digits
        return $number;
    }

    public function run()
    {
        // Use Faker with Arabic locale
        $faker = Faker::create('ar_SA');

        // Create 50 fake cars with Arabic data
        for ($i = 0; $i < 50; $i++) {
            $car = Car::create([
                'car_name' => $faker->randomElement(['تويوتا بريوس', 'نيسان ليف', 'شيفروليه فولت', 'هوندا إنسايت']),
                'license_plate' => $this->generateArabicLetters(3) . '-' . $faker->numberBetween(1000, 9999), // Arabic letters + 4 numbers
                'model_year' => $faker->year($max = 'now'),
                'car_type' => $faker->randomElement(['هايبرد', 'كهرباء', 'بنزين']),
                'owner_name' => $faker->name,
                'phone_number' => $this->generateSaudiPhoneNumber(), // Generate Saudi phone number
                'email' => $faker->safeEmail,
                'status' => $faker->randomElement([0, 1, 2]),
            ]);

            // Create random services for each car in Arabic
            for ($j = 0; $j < rand(1, 3); $j++) {
                Service::create([
                    'car_id' => $car->id,
                    'service_name' => $faker->randomElement(['تغيير زيت', 'فحص شامل', 'تغيير إطارات', 'تغيير فرامل', 'صيانة محرك']),
                    'price' => $faker->randomFloat(2, 100, 1000), // random price between 100 and 1000
                ]);
            }
        }
    }
}
