<div>
    <div class="mt-5">
        <div class="col-xl-12">
            <h2>البنوك والحسابات</h2>
            <button wire:click="createBank" class="btn btn-primary my-3">
                إضافة بنك جديد
            </button>

            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">البنوك</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table key-buttons text-md-nowrap">
                            <thead>
                                <tr>
                                    <th class="border-bottom-0">اسم البنك</th>
                                    <th class="border-bottom-0">الحسابات المرتبطة</th>
                                    <th class="border-bottom-0">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($banks as $bank)
                                    <tr>
                                        <td>{{ $bank->name }}</td>
                                        <td>
                                            @if($bank->accounts->count() > 0)
                                                @foreach ($bank->accounts as $account)
                                                    <div class="mb-2">
                                                        <span class="badge bg-secondary me-2">{{ $account->account_number }}</span>
                                                        <button wire:click="editAccount({{ $account->id }})"
                                                            class="btn btn-warning btn-sm">تعديل الحساب</button>
                                                        <button wire:click="confirmDeleteAccount({{ $account->id }})"
                                                            class="btn btn-danger btn-sm">حذف الحساب</button>
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">لا توجد حسابات مرتبطة</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button wire:click="addAccount({{ $bank->id }})"
                                                class="btn btn-success">إضافة حساب</button>
                                            <button wire:click="editBank({{ $bank->id }})"
                                                class="btn btn-warning">تعديل بيانات البنك</button>
                                            <button wire:click="confirmDeleteBank({{ $bank->id }})"
                                                class="btn btn-danger">حذف البنك</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">
                                            <div class="text-muted">
                                                <h5>لا توجد بنوك مسجلة</h5>
                                                <p>قم بإضافة بنك جديد للبدء</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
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
                        @error('account_number')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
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

    <!-- مودال تأكيد الحذف -->
    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">تأكيد الحذف</h5>
                        <button type="button" class="btn-close" wire:click="cancelDelete"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ $deleteMessage }}</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="cancelDelete">إلغاء</button>
                        <button class="btn btn-danger" wire:click="confirmDelete">حذف</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <style>
        .modal {
            background-color: rgba(0, 0, 0, 0.5);
        }
        [wire\:loading] {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
</div>
