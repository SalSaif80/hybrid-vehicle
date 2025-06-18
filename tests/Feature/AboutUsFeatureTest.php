<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\AboutUs;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AboutUsFeatureTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();

        // إنشاء مستخدم للاختبار
        $this->user = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password')
        ]);
    }

    /**
     * اختبار إنشاء محتوى "من نحن" جديد
     * Test creating new about us content
     */
    public function test_authenticated_user_can_create_about_us_content()
    {
        $aboutUsData = [
            'title' => 'من نحن - اختبار',
            'description' => 'نحن شركة متخصصة في صيانة المركبات الهجينة والكهربائية'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('about-us.store'), $aboutUsData);

        $response->assertRedirect(route('dashboard.about-us.create'));
        $response->assertSessionHas('success', 'تم تحديث قسم "حولنا" بنجاح.');

        $this->assertDatabaseHas('about_us', [
            'title' => 'من نحن - اختبار',
            'description' => 'نحن شركة متخصصة في صيانة المركبات الهجينة والكهربائية'
        ]);
    }

    /**
     * اختبار التحقق من صحة البيانات المطلوبة
     * Test required field validation
     */
    public function test_title_is_required_when_creating_about_us()
    {
        $aboutUsData = [
            'title' => '', // عنوان فارغ
            'description' => 'وصف بدون عنوان'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('about-us.store'), $aboutUsData);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseMissing('about_us', [
            'description' => 'وصف بدون عنوان'
        ]);
    }



    /**
     * اختبار تحديث محتوى "من نحن"
     * Test updating about us content
     */
    public function test_authenticated_user_can_update_about_us_content()
    {
        $aboutUs = AboutUs::create([
            'title' => 'عنوان قديم',
            'description' => 'وصف قديم'
        ]);

        $updatedData = [
            'title' => 'عنوان محدث',
            'description' => 'وصف محدث'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('about-us.update', $aboutUs->id), $updatedData);

        $response->assertRedirect(route('dashboard.about-us.create'));
        $response->assertSessionHas('success', 'تم تحديث قسم "حولنا" بنجاح.');

        $this->assertDatabaseHas('about_us', [
            'id' => $aboutUs->id,
            'title' => 'عنوان محدث',
            'description' => 'وصف محدث'
        ]);
    }

    /**
     * اختبار حذف محتوى "من نحن"
     * Test deleting about us content
     */
    public function test_authenticated_user_can_delete_about_us_content()
    {
        $aboutUs = AboutUs::create([
            'title' => 'محتوى للحذف',
            'description' => 'سيتم حذف هذا المحتوى'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('about-us.destroy', $aboutUs->id));

        $response->assertRedirect(route('dashboard.about-us.create'));
        $response->assertSessionHas('success', 'تم حذف قسم "حولنا" بنجاح.');

        $this->assertDatabaseMissing('about_us', [
            'id' => $aboutUs->id
        ]);
    }

    /**
     * اختبار منع الوصول للمستخدمين غير المصرح لهم
     * Test unauthenticated users cannot access dashboard pages
     */
    public function test_unauthenticated_user_cannot_access_about_us_dashboard()
    {
        $response = $this->get(route('dashboard.about-us.create'));

        $response->assertRedirect(route('login'));
    }

    /**
     * اختبار منع إنشاء محتوى من مستخدم غير مصرح له
     * Test unauthenticated users cannot create content
     */
    public function test_unauthenticated_user_cannot_create_about_us_content()
    {
        $aboutUsData = [
            'title' => 'محاولة غير مصرحة',
            'description' => 'لا يجب أن يتم إنشاء هذا المحتوى'
        ];

        $response = $this->post(route('about-us.store'), $aboutUsData);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('about_us', $aboutUsData);
    }



    /**
     * اختبار تحديث بيانات مع validation
     * Test updating with validation errors
     */
    public function test_update_requires_valid_title()
    {
        $aboutUs = AboutUs::create([
            'title' => 'عنوان صحيح',
            'description' => 'وصف صحيح'
        ]);

        $invalidData = [
            'title' => '', // عنوان فارغ
            'description' => 'وصف جديد'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('about-us.update', $aboutUs->id), $invalidData);

        $response->assertSessionHasErrors(['title']);

        // التأكد من عدم تحديث البيانات
        $this->assertDatabaseHas('about_us', [
            'id' => $aboutUs->id,
            'title' => 'عنوان صحيح', // لم يتغير
            'description' => 'وصف صحيح' // لم يتغير
        ]);
    }

    /**
     * اختبار تحديث البيانات بوصف فارغ (مسموح)
     * Test updating with empty description (allowed)
     */
    public function test_description_can_be_empty_when_updating()
    {
        $aboutUs = AboutUs::create([
            'title' => 'عنوان مع وصف',
            'description' => 'وصف سابق'
        ]);

        $updatedData = [
            'title' => 'عنوان محدث',
            'description' => '' // وصف فارغ (مسموح)
        ];

        $response = $this->actingAs($this->user)
            ->put(route('about-us.update', $aboutUs->id), $updatedData);

        $response->assertRedirect(route('dashboard.about-us.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('about_us', [
            'id' => $aboutUs->id,
            'title' => 'عنوان محدث',
            'description' => null // Laravel converts empty strings to null
        ]);
    }
}
