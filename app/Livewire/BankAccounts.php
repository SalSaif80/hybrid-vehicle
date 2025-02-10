<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Bank;
use App\Models\Account;

class BankAccounts extends Component
{
    public $banks, $name, $bank_id, $account_number, $selectedBank, $selectedAccount;
    public $showBankModal = false,
        $showAccountModal = false;
    public $isEditingBank = false,
        $isEditingAccount = false;

    public function render()
    {
        $this->banks = Bank::with('accounts')->get();
        return view('livewire.bank-accounts');
    }

    // فتح مودال لإنشاء بنك جديد
    public function createBank()
    {
        $this->resetFields();
        $this->showBankModal = true;
        $this->isEditingBank = false;
    }

    // حفظ البنك (إضافة أو تعديل)
    public function saveBank()
    {
        if ($this->bank_id) {
            // تحديث البنك إذا كان موجودًا
            $bank = Bank::find($this->bank_id);
            if ($bank) {
                $bank->update(['name' => $this->name]);
            }
        } else {
            // إنشاء بنك جديد
            $bank = Bank::create(['name' => $this->name]);
        }

        $this->selectedBank = $bank; // تحديد البنك المضاف أو المعدل كـ selectedBank
        $this->resetFields();
        $this->banks = Bank::with('accounts')->get(); // تحديث القائمة بعد الإضافة
    }

    // فتح مودال تعديل البنك
    public function editBank($id)
    {
        $bank = Bank::find($id);
        $this->bank_id = $bank->id;
        $this->name = $bank->name;
        $this->isEditingBank = true;
        $this->showBankModal = true;
    }

    // حذف البنك
    public function deleteBank($id)
    {
        $bank = Bank::find($id);
        if ($bank->accounts()->count() == 0) {
            $bank->delete();
        } else {
            session()->flash('error', 'لا يمكن حذف البنك لوجود حسابات مرتبطة به');
        }
    }

    // فتح مودال لإضافة حساب
    public function addAccount($bankId)
    {
        $this->selectedBank = Bank::find($bankId);

        if (!$this->selectedBank) {
            session()->flash('error', 'البنك غير موجود، الرجاء المحاولة مجددًا.');
            return;
        }

        $this->account_number = ''; // مسح البيانات القديمة
        $this->showAccountModal = true;
    }

    // حفظ الحساب (إضافة أو تعديل)
    public function saveAccount()
    {
        if (!$this->selectedBank || !$this->selectedBank->id) {
            session()->flash('error', 'يرجى اختيار بنك صالح قبل إضافة الحساب');
            return;
        }

        if ($this->selectedAccount) {
            // تحديث الحساب إذا كان موجودًا
            $account = Account::find($this->selectedAccount->id);
            if ($account) {
                $account->update([
                    'account_number' => $this->account_number,
                    'bank_id' => $this->selectedBank->id,
                ]);
            }
        } else {
            // إنشاء حساب جديد
            Account::create([
                'account_number' => $this->account_number,
                'bank_id' => $this->selectedBank->id,
            ]);
        }

        $this->resetFields();
        $this->banks = Bank::with('accounts')->get(); // تحديث القائمة بعد الإضافة
    }

    // تعديل الحساب
    public function editAccount($accountId)
    {
        $account = Account::find($accountId);
        $this->selectedAccount = $account;
        $this->account_number = $account->account_number;
        $this->selectedBank = $account->bank;
        $this->isEditingAccount = true;
        $this->showAccountModal = true;
    }

    // حذف الحساب
    public function deleteAccount($id)
    {
        Account::find($id)->delete();
    }

    // إعادة ضبط الحقول
    public function resetFields()
    {
        $this->name = '';
        $this->account_number = '';
        $this->bank_id = null;
        $this->selectedBank = null;
        $this->selectedAccount = null;
        $this->showBankModal = false;
        $this->showAccountModal = false;
        $this->isEditingBank = false;
        $this->isEditingAccount = false;
    }
}