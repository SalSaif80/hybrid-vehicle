<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fact;

class FactSeeder extends Seeder
{
    public function run()
    {
        $facts = [
            // [
            //     'title' => 'سنوات في الخدمة',
            //     'count' => 10,
            //     'icon' => 'fa fa-calendar-alt',
            // ],
            // [
            //     'title' => 'فنيون محترفون',
            //     'count' => 10,
            //     'icon' => 'fa fa-wrench',
            // ],
            // [
            //     'title' => 'عملاء راضون',
            //     'count' => 500,
            //     'icon' => 'fa fa-smile',
            // ],
            // [
            //     'title' => 'خدمات منجزة',
            //     'count' => 1200,
            //     'icon' => 'fa fa-tools',
            // ],
        ];

        foreach ($facts as $fact) {
            Fact::create($fact);
        }
    }
}
