<!-- Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" role="dialog" aria-labelledby="addServiceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServiceModalLabel">إضافة خدمة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('services.store') }}" method="POST" id="addServiceForm">
                    @csrf
                    <div class="form-group">
                        <label for="service_name">اسم الخدمة</label>
                        <input type="text" name="service_name" id="service_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="price">سعر الخدمة</label>
                        <input type="number" name="price" id="price" class="form-control" step="0.01"
                            required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                        <button type="submit" class="btn btn-primary">إضافة الخدمة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
