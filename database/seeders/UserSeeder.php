<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // إنشاء مستخدم بإيميل وكلمة مرور محددين
        User::create([
            'name' => 'المدير',
            'email' => 'admin@admin.com',
            'password' => Hash::make('11111111'), // تشفير كلمة المرور
        ]);
    }
}
