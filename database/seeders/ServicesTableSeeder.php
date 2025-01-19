<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ServicesTableSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('ar_SA'); // Create a Faker instance for Arabic (Saudi Arabia)

        // Array of sample service names in Arabic
        $serviceNames = ['تغيير الزيت', 'فحص شامل للسيارة', 'استبدال الإطارات', 'تنظيف المحرك', 'تصليح الفرامل', 'فحص نظام التوجيه', 'استبدال البطارية', 'تلميع السيارة', 'فحص الأنظمة الكهربائية', 'تغيير فلتر الهواء', 'فحص نظام التعليق', 'إصلاح نظام العادم', 'توازن العجلات', 'تغيير سائل الفرامل', 'فحص مستوى السوائل', 'استبدال مصابيح السيارة', 'خدمة تكييف الهواء', 'فحص نظام الإشعال', 'إصلاح صندوق التروس', 'تنظيف خزان الوقود', 'إعادة ضبط نظام إدارة المحرك', 'تغيير سائل نقل الحركة', 'صيانة نظام الفرامل', 'فحص نظام المكابح المانعة للانزلاق (ABS)', 'تشخيص الأعطال بالكمبيوتر', 'إصلاح الزجاج الأمامي', 'تغيير حزام التوقيت', 'تنظيف مجاري التهوية', 'إعادة تهيئة العجلات', 'فحص السخانات'];

        // Generate fake services
        foreach ($serviceNames as $name) {
            DB::table('services')->insert([
                'service_name' => $name,
                'price' => rand(50, 1000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
