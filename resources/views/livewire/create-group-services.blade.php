<div>
    @if ($is_index_page)
        <!-- جدول العروض المفعلة -->
        @include('dashboard.group_service.table')

        <!-- جدول العروض المعطلة -->
        <div class="px-2">
            <h4>العروض المعطلة</h4>
            <div class="card mg-b-20 ">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">العروض المعطلة</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0 text-md-nowrap">
                            <thead>
                                <tr>
                                    <th>اسم الخدمات</th>
                                    <th>وصف الخدمات</th>
                                    <th>إجمالي قبل الخصم</th>
                                    <th>قيمة الخصم</th>
                                    <th>إجمالي بعد الخصم</th>
                                    <th>نسبة الضريبة</th>
                                    <th>إجمالي مع الضريبة</th>
                                    <th>الخدمات</th>
                                    <th>العمليات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($disabled_groups as $group)
                                    <tr>
                                        <td>{{ $group->name }}</td>
                                        <td>{{ $group->description }}</td>
                                        <td>{{ $group->total_befor_discount }}</td>
                                        <td>{{ $group->discount_value }}</td>
                                        <td>{{ $group->total_after_discount }}</td>
                                        <td>{{ $group->tax_rate }}</td>
                                        <td>{{ $group->total_with_tax }}</td>
                                        <td>
                                            <ul>
                                                @foreach ($group->services as $service)
                                                    <li>{{ $service->service_name }} - {{ $service->price }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>
                                            {{-- <button wire:click="editGroup({{ $group->id }})"
                                                class="btn bg-warning">تعديل</button>
                                            <button class="btn btn-danger"
                                                onclick="confirmDelete({{ $group->id }})">حذف</button> --}}
                                            <!-- زر تمكين/تعطيل -->
                                            <button wire:click="toggleActive({{ $group->id }})"
                                                class="btn {{ $group->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                {{ $group->is_active ? 'إخفاء الخدمة' : 'إظهار الخدمة' }}
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @elseif($is_edit_page)
        @include('dashboard.group_service.edit')
    @else
        @include('dashboard.group_service.create')
    @endif
</div>
