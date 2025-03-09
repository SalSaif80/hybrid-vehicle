<div aria-hidden="true" aria-labelledby="visitsModalLabel{{ $car->id }}" class="modal fade"
    id="visitsModal{{ $car->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">زيارات السيارة: {{ $car->car_name }}</h5>
                <button aria-label="إغلاق" class="btn-close" data-bs-dismiss="modal" type="button"></button>
            </div>
            <div class="modal-body">
                @if ($car->visits->count() > 0)
                    <ul class="list-group ">
                        @foreach ($car->visits as $visit)
                            <li class="list-group-item mb-3">
                                <strong>التاريخ:</strong>
                                {{ $visit->created_at->format('l, F j, Y \a\t h:i A') }}

                                <br>
                                <br>
                                <strong>الملاحظات:</strong>
                                {{ $visit->notes ?? 'لا توجد ملاحظات' }}
                                <br>
                                <br>
                                <strong>ممشى السيارة:</strong>
                                {{ $visit->mileage }} كلم
                                <br>
                                <br>
                                @if ($visit->services->isNotEmpty())
                                    <strong>السعر الإجمالي:</strong>
                                    {{ $visit->total_price }}
                                    <img alt="" class="img-fluid"
                                        src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                        width="20px">
                                    <br><br>

                                    <strong>الخصم:</strong>
                                    {{ $visit->discount }}
                                    <img alt="" class="img-fluid"
                                        src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                        width="20px">
                                    <br><br>

                                    <strong>الضريبة:</strong>
                                    {{ $visit->tax }} %
                                    <br><br>

                                    @php
                                        $total_after_discount = $visit->total_price - $visit->discount;
                                        $total_after_tax =
                                            $total_after_discount + ($total_after_discount * $visit->tax) / 100;
                                    @endphp

                                    <strong>الإجمالي بعد الخصم:</strong>
                                    {{ number_format($total_after_discount, 2) }}
                                    <img alt="" class="img-fluid"
                                        src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                        width="20px">
                                    <br><br>

                                    <strong>الإجمالي بعد الخصم والضريبة:</strong>
                                    {{ number_format($total_after_tax, 2) }}
                                    <img alt="" class="img-fluid"
                                        src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                        width="20px">
                                    <br><br>
                                @endif

                                @livewire('visit-status', ['visitId' => $visit->id, 'status' => $visit->status])

                                <br>
                                <br>
                                <strong>الخدمات:</strong>
                                <ul>
                                    @if ($visit->services->isNotEmpty())
                                        @foreach ($visit->services as $service)
                                            <li>
                                                <strong>{{ $service->service_name }}</strong>

                                                @if (!is_null($service->price))
                                                    : {{ $service->price }}

                                                    <img alt="" class="img-fluid"
                                                        src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                        width="20px">
                                                @endif
                                            </li>
                                        @endforeach
                                    @else
                                        <li>لا توجد خدمات مضافة لهذه الزيارة.</li>
                                    @endif

                                </ul>

                                @livewire('show-actions-based-on-visit-status', ['visitId' => $visit->id, 'status' => $visit->status])
                                @include('dashboard.car.confirmDeleteVisit')
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-center text-muted">لا توجد زيارات مسجلة.</p>
                @endif

            </div>
        </div>
    </div>
</div>
