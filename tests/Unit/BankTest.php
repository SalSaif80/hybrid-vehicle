<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Bank;
use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BankTest extends TestCase
{
    use RefreshDatabase;

    /**
     * اختبار إنشاء بنك جديد
     * Test creating a new bank
     */
    public function test_can_create_bank()
    {
        $bankData = [
            'name' => 'البنك الأهلي التجاري'
        ];

        $bank = Bank::create($bankData);

        $this->assertInstanceOf(Bank::class, $bank);
        $this->assertEquals('البنك الأهلي التجاري', $bank->name);
        $this->assertDatabaseHas('banks', [
            'name' => 'البنك الأهلي التجاري'
        ]);
    }

    /**
     * اختبار حذف البنك عندما لا يحتوي على حسابات
     * Test that bank can be deleted when it has no accounts
     */
    public function test_bank_can_be_deleted_when_no_accounts()
    {
        $bank = Bank::create([
            'name' => 'بنك الراجحي'
        ]);

        $this->assertTrue($bank->canBeDeleted());
    }

    /**
     * اختبار عدم إمكانية حذف البنك عندما يحتوي على حسابات
     * Test that bank cannot be deleted when it has accounts
     */
    public function test_bank_cannot_be_deleted_when_has_accounts()
    {
        $bank = Bank::create([
            'name' => 'بنك الإنماء'
        ]);

        // إضافة حساب للبنك
        Account::create([
            'account_number' => '1234567890',
            'bank_id' => $bank->id
        ]);

        $this->assertFalse($bank->canBeDeleted());
    }

    /**
     * اختبار العلاقة بين البنك والحسابات
     * Test the relationship between bank and accounts
     */
    public function test_bank_has_many_accounts_relationship()
    {
        $bank = Bank::create([
            'name' => 'البنك السعودي للاستثمار'
        ]);

        $account1 = Account::create([
            'account_number' => '1111111111',
            'bank_id' => $bank->id
        ]);

        $account2 = Account::create([
            'account_number' => '2222222222',
            'bank_id' => $bank->id
        ]);

        $this->assertEquals(2, $bank->accounts()->count());
        $this->assertTrue($bank->accounts->contains($account1));
        $this->assertTrue($bank->accounts->contains($account2));
    }

    /**
     * اختبار تحديث بيانات البنك
     * Test updating bank data
     */
    public function test_can_update_bank()
    {
        $bank = Bank::create([
            'name' => 'البنك العربي'
        ]);

        $bank->update([
            'name' => 'البنك العربي السعودي'
        ]);

        $this->assertEquals('البنك العربي السعودي', $bank->fresh()->name);
        $this->assertDatabaseHas('banks', [
            'id' => $bank->id,
            'name' => 'البنك العربي السعودي'
        ]);
    }
}
