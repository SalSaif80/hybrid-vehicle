{{-- Group Service Creation --}}
<div class="col-xl-12">
    <button wire:click="returnToIndex" class="btn btn-outline-primary mb-3">الرجوع لجدول الخدمات المتعددة</button>
    <div class="card mg-b-20">
        <div class="card-header pb-0">
            <div class="d-flex justify-content-between">
                <h4 class="card-title mg-b-0">إنشاء الخدمات المتعددة</h4>
                <i class="mdi mdi-dots-horizontal text-gray"></i>
            </div>
        </div>
        <div class="card-body">

            <div class="form-group">
                <label for="name">اسم الخدمة</label>
                <input wire:model="name" type="text" class="form-control" step="0.01">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">وصف الخدمة</label>
                <input wire:model="description" type="text" class="form-control" step="0.01">
                @error('description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <h5>اختر الخدمات:</h5>

            @forelse ($services as $service)
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="service-{{ $service->id }}"
                        wire:model.live="selected_service_ids" value="{{ $service->id }}">
                    &nbsp;
                    &nbsp;
                    &nbsp;
                    <label class="form-check-label" for="service-{{ $service->id }}">
                        {{ $service->service_name }} - السعر: {{ $service->price }}
                    </label>
                </div>
            @empty
                <div class="alert alert-warning rounded" role="alert">
                    <b>يفضل إضافة الخدمات الفردية أولاً قبل إضافة الخدمة المتعددة، ولكنها ليست ضرورية.
                    </b>
                </div>
            @endforelse

            <div class="form-group">
                <label for="discount">قيمة الخصم</label>
                <input wire:model.live="discount_value" type="number" class="form-control" step="0.01"
                    wire:change="calculateTotals">
                @error('discount_value')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="tax">نسبة الضريبة</label>
                <input wire:model.live="tax_rate" type="number" class="form-control" step="0.01"
                    wire:change="calculateTotals" readonly>
                @error('tax_rate')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <h5>إجمالي السعر قبل الخصم: {{ number_format($total_before_discount, 2) }}</h5>
            <h5>إجمالي السعر بعد الخصم: {{ number_format($total_after_discount, 2) }}</h5>
            <h5>السعر مع الضريبة: {{ number_format($total_with_tax, 2) }}</h5>

            <button wire:click="submit" class="btn btn-success mt-3">إضافة الخدمات للمجموعة</button>

            @if (session()->has('message'))
                <div class="alert alert-success mt-3">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </div>
</div>
