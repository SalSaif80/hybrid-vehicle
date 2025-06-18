<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Bank;
use App\Models\Account;

class BankAccounts extends Component
{
    public $banks, $name, $bank_id, $account_number, $selectedBank, $selectedAccount;
    public $showBankModal = false,
        $showAccountModal = false,
        $showDeleteModal = false;
    public $isEditingBank = false,
        $isEditingAccount = false;
    public $deleteType, $deleteId, $deleteMessage;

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

    // تأكيد حذف البنك
    public function confirmDeleteBank($id)
    {
        $bank = Bank::find($id);
        if ($bank->accounts()->count() > 0) {
            session()->flash('error', 'لا يمكن حذف البنك لوجود حسابات مرتبطة به');
            return;
        }

        $this->deleteType = 'bank';
        $this->deleteId = $id;
        $this->deleteMessage = 'هل أنت متأكد من حذف البنك "' . $bank->name . '"؟';
        $this->showDeleteModal = true;
    }

    // حذف البنك
    public function deleteBank()
    {
        $bank = Bank::find($this->deleteId);
        if ($bank) {
            $bank->delete();
        }
        $this->cancelDelete();
        $this->banks = Bank::with('accounts')->get();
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

    // تأكيد حذف الحساب
    public function confirmDeleteAccount($id)
    {
        $account = Account::find($id);
        $this->deleteType = 'account';
        $this->deleteId = $id;
        $this->deleteMessage = 'هل أنت متأكد من حذف الحساب رقم "' . $account->account_number . '"؟';
        $this->showDeleteModal = true;
    }

    // حذف الحساب
    public function deleteAccount()
    {
        $account = Account::find($this->deleteId);
        if ($account) {
            $account->delete();
        }
        $this->cancelDelete();
        $this->banks = Bank::with('accounts')->get();
    }

    // تأكيد الحذف
    public function confirmDelete()
    {
        if ($this->deleteType == 'bank') {
            $this->deleteBank();
        } elseif ($this->deleteType == 'account') {
            $this->deleteAccount();
        }
    }

    // إلغاء الحذف
    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deleteType = null;
        $this->deleteId = null;
        $this->deleteMessage = '';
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
