<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\AboutUs;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AboutUsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * اختبار إنشاء محتوى "من نحن" جديد
     * Test creating a new AboutUs record
     */
    public function test_can_create_about_us_content()
    {
        $aboutUsData = [
            'title' => 'من نحن',
            'description' => 'نحن شركة متخصصة في صيانة المركبات الهجينة'
        ];

        $aboutUs = AboutUs::create($aboutUsData);

        $this->assertInstanceOf(AboutUs::class, $aboutUs);
        $this->assertEquals('من نحن', $aboutUs->title);
        $this->assertEquals('نحن شركة متخصصة في صيانة المركبات الهجينة', $aboutUs->description);
    }

    /**
     * اختبار تحديث محتوى "من نحن"
     * Test updating AboutUs content
     */
    public function test_can_update_about_us_content()
    {
        $aboutUs = AboutUs::create([
            'title' => 'من نحن',
            'description' => 'وصف قديم'
        ]);

        $aboutUs->update([
            'description' => 'وصف جديد محدث'
        ]);

        $this->assertEquals('وصف جديد محدث', $aboutUs->fresh()->description);
    }

    /**
     * اختبار الحقول المطلوبة
     * Test required fields
     */
    public function test_fillable_fields_are_correct()
    {
        $aboutUs = new AboutUs();
        $expectedFillable = ['title', 'description'];

        $this->assertEquals($expectedFillable, $aboutUs->getFillable());
    }

    /**
     * اختبار حفظ البيانات في قاعدة البيانات
     * Test data is saved in database
     */
    public function test_data_is_saved_in_database()
    {
        AboutUs::create([
            'title' => 'اختبار العنوان',
            'description' => 'اختبار الوصف'
        ]);

        $this->assertDatabaseHas('about_us', [
            'title' => 'اختبار العنوان',
            'description' => 'اختبار الوصف'
        ]);
    }
}
