<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // \App\Models\User::factory(10)->create();
        $this->call([
            // CarSeeder::class,
            UserSeeder::class,
            // ServicesTableSeeder::class,
            // FactSeeder::class,
            GeneralSettingSeeder::class,
        ]);

        // $faker = Faker::create();

        // // Seeding car types
        // $carTypes = ['بنزين', 'ديزل', 'هايبرد', 'كهربائي'];
        // $carTypeIds = [];
        // foreach ($carTypes as $type) {
        //     $carTypeIds[] = DB::table('car_types')->insertGetId(['name' => $type]);
        // }

        // // Seeding services
        // $serviceNames = ['تغيير زيت', 'فحص شامل', 'إصلاح الفرامل', 'تنظيف المحرك', 'تغيير البطارية'];
        // $serviceIds = [];
        // foreach ($serviceNames as $service) {
        //     $serviceIds[] = DB::table('services')->insertGetId([
        //         'service_name' => $service,
        //         'price' => $faker->randomFloat(2, 50, 500),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // Seeding cars
        // $carIds = [];
        // for ($i = 0; $i < 20; $i++) {
        //     $carIds[] = DB::table('cars')->insertGetId([
        //         'car_name' => $faker->company . ' ' . $faker->word,
        //         'license_plate' => strtoupper($faker->bothify('??-####')),
        //         'model_year' => $faker->year,
        //         'owner_name' => $faker->name,
        //         'phone_number' => $faker->phoneNumber,
        //         'email' => $faker->unique()->safeEmail,
        //         'car_type_id' => $faker->randomElement($carTypeIds),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // Seeding groups
        // $groupIds = [];
        // for ($i = 0; $i < 5; $i++) {
        //     $totalBeforeDiscount = $faker->randomFloat(2, 100, 1000);
        //     $discount = $faker->randomFloat(2, 5, 100);
        //     $totalAfterDiscount = $totalBeforeDiscount - $discount;
        //     $taxRate = 15;
        //     $totalWithTax = $totalAfterDiscount + $totalAfterDiscount * ($taxRate / 100);

        //     $groupIds[] = DB::table('groups')->insertGetId([
        //         'name' => $faker->word,
        //         'description' => $faker->sentence,
        //         'total_befor_discount' => $totalBeforeDiscount,
        //         'discount_value' => $discount,
        //         'total_after_discount' => $totalAfterDiscount,
        //         'tax_rate' => $taxRate,
        //         'total_with_tax' => $totalWithTax,
        //         'is_active' => $faker->boolean,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // Seeding group_services
        // foreach ($groupIds as $groupId) {
        //     foreach ($faker->randomElements($serviceIds, rand(2, 5)) as $serviceId) {
        //         DB::table('group_services')->insert([
        //             'group_id' => $groupId,
        //             'service_id' => $serviceId,
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]);
        //     }
        // }

        // // Seeding car visits
        // $visitIds = [];
        // foreach ($carIds as $carId) {
        //     $visitIds[] = DB::table('car_visits')->insertGetId([
        //         'car_id' => $carId,
        //         'total_price' => $faker->randomFloat(2, 100, 2000),
        //         'discount' => $faker->randomFloat(2, 10, 200),
        //         'tax' => $faker->randomFloat(2, 5, 100),
        //         'mileage' => $faker->numberBetween(10000, 200000),
        //         'status' => $faker->randomElement(['0', '1', '2']),
        //         'visit_date' => Carbon::now()->subDays(rand(1, 30)),
        //         'notes' => $faker->text,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // // Seeding visit_services
        // foreach ($visitIds as $visitId) {
        //     foreach ($faker->randomElements($serviceIds, rand(1, 3)) as $serviceId) {
        //         DB::table('visit_services')->insert([
        //             'car_visit_id' => $visitId,
        //             'service_id' => $serviceId,
        //             'price' => $faker->randomFloat(2, 50, 500),
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]);
        //     }
        // }

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}