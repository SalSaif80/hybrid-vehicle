<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarsTable extends Migration
{
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('car_name'); // اسم السيارة
            $table->string('license_plate')->nullable(); // لوحة السيارة
            $table->year('model_year')->nullable(); // موديل السيارة
            $table->string('car_type')->nullable(); // نوع السيارة
            $table->string('owner_name'); // صاحب السيارة
            $table->string('phone_number'); // رقم الهاتف الأرضي
            $table->string('email')->nullable(); // البريد الإلكتروني
            $table->string('total_price');
            $table->string('discount')->nullable();
            $table->string('tax');
            $table->string('status')->default(0);
            // $table->string('invoice_number')->unique();
            // $table->date('invoice_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cars');
    }
}
