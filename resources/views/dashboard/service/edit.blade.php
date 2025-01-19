<!-- Modal -->
<div class="modal fade" id="editServiceModal-{{ $service->id }}" tabindex="-1" role="dialog"
    aria-labelledby="editServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editServiceModalLabel">تعديل الخدمة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('services.update', $service->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <div class="form-group">
                        <label for="edit_service_name">اسم الخدمة</label>
                        <input type="text" name="service_name" class="form-control"
                            value="{{ $service->service_name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_price">سعر الخدمة</label>
                        <input type="number" name="price" class="form-control" value="{{ $service->price }}"
                            step="0.01" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
