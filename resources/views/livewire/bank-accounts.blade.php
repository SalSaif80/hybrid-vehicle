<div class="my-5">
    <button wire:click="createBank" class="btn btn-primary">إضافة بنك</button>

    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table mt-4">
        <thead>
            <tr>
                <th>اسم البنك</th>
                <th>الحسابات المرتبطة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($banks as $bank)
                <tr>
                    <td>{{ $bank->name }}</td>
                    <td>
                        <ul>
                            @foreach ($bank->accounts as $account)
                                <li>
                                    {{ $account->account_number }}
                                    <button wire:click="editAccount({{ $account->id }})"
                                        class="btn btn-sm btn-warning">تعديل</button>
                                    <button wire:click="deleteAccount({{ $account->id }})"
                                        class="btn btn-sm btn-danger">حذف</button>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <button wire:click="addAccount({{ $bank->id }})" class="btn btn-success">إضافة حساب</button>
                        <button wire:click="editBank({{ $bank->id }})" class="btn btn-warning">تعديل</button>
                        <button wire:click="deleteBank({{ $bank->id }})" class="btn btn-danger">حذف</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- مودال البنك -->
    @if ($showBankModal)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $isEditingBank ? 'تعديل البنك' : 'إضافة بنك' }}</h5>
                        <button type="button" class="btn-close" wire:click="resetFields"></button>
                    </div>
                    <div class="modal-body">
                        <label>اسم البنك:</label>
                        <input type="text" wire:model="name" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="resetFields">إغلاق</button>
                        <button class="btn btn-primary" wire:click="saveBank">حفظ</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- مودال الحساب -->
    @if ($showAccountModal)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $isEditingAccount ? 'تعديل الحساب' : 'إضافة حساب للبنك' }}</h5>
                        <button type="button" class="btn-close" wire:click="resetFields"></button>
                    </div>
                    <div class="modal-body">
                        <label>رقم الحساب:</label>
                        <input type="text" wire:model="account_number" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="resetFields">إغلاق</button>
                        <button class="btn btn-primary" wire:click="saveAccount">حفظ</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
